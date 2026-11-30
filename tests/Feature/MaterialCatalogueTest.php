<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\MaterialCategory;
use App\Enums\UserRole;
use App\Models\Material;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * Catalogue du matériel conseillé, base du simulateur de devis.
 */
class MaterialCatalogueTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @param  array<string, mixed>  $overrides
     */
    protected function material(array $overrides = []): Material
    {
        return Material::create([
            'name' => 'Borne WiFi 6 intérieure PoE',
            'category' => MaterialCategory::IndoorAccessPoint,
            'price_cents' => 8990,
            'unit' => 'pièce',
            ...$overrides,
        ]);
    }

    #[Test]
    public function un_editeur_ajoute_un_materiel_depuis_le_back_office(): void
    {
        $this->actingAs($this->userWithRole(UserRole::Editor))
            ->post(route('admin.materials.store'), [
                'name' => 'Borne WiFi 6 extérieure',
                'category' => MaterialCategory::OutdoorAccessPoint->value,
                'reference' => 'Modèle d’exemple',
                'price_cents' => 12990,
                'unit' => 'pièce',
                'supplier' => 'Vendeur d’exemple',
                'purchase_url' => 'https://example.test/borne',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.materials.index'))
            ->assertSessionHasNoErrors();

        $material = Material::query()->sole();

        // Saisir un prix, c'est l'avoir constaté aujourd'hui.
        $this->assertTrue($material->checked_on->isToday());
        $this->assertSame('129,90 €', str_replace("\u{00A0}", ' ', $material->formattedPrice()));
    }

    #[Test]
    public function corriger_le_prix_remet_la_date_de_verification_a_jour(): void
    {
        $material = $this->material(['checked_on' => today()->subMonths(6)]);

        $this->assertTrue($material->isStale());

        $material->update(['price_cents' => 9490]);

        $this->assertTrue($material->fresh()->checked_on->isToday());
        $this->assertFalse($material->fresh()->isStale());
    }

    #[Test]
    public function un_prix_ancien_est_signale_au_tableau_de_bord(): void
    {
        $this->material(['checked_on' => today()->subMonths(4)]);
        $this->material(['name' => 'Switch PoE 8 ports', 'category' => MaterialCategory::Switch]);

        $this->actingAs($this->userWithRole(UserRole::Admin))
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Un prix de matériel n’a pas été revérifié depuis trois mois', escape: false);
    }

    #[Test]
    public function un_materiel_retire_du_simulateur_n_est_plus_signale(): void
    {
        $this->material(['checked_on' => today()->subMonths(4), 'is_active' => false]);

        $this->assertSame(0, Material::query()->stale()->count());
    }

    #[Test]
    public function la_liste_du_catalogue_s_affiche(): void
    {
        $this->material();
        $editor = $this->userWithRole(UserRole::Editor);

        $this->actingAs($editor)
            ->get(route('admin.materials.index'))
            ->assertOk()
            ->assertSee('Borne WiFi 6 intérieure PoE')
            ->assertSee('Borne WiFi intérieure');

        $this->actingAs($editor)
            ->get(route('admin.materials.create'))
            ->assertOk()
            ->assertSee('Lien d’achat', escape: false)
            ->assertSee('Prix vérifié le', escape: false);
    }

    #[Test]
    public function un_conseiller_n_a_pas_acces_au_catalogue(): void
    {
        $this->actingAs($this->userWithRole(UserRole::Adviser))
            ->get(route('admin.materials.index'))
            ->assertForbidden();
    }

    #[Test]
    public function la_regle_de_dimensionnement_du_wifi_est_reglable(): void
    {
        $this->assertSame(50, config('site.estimator.wifi_m2_per_access_point'));
    }
}
