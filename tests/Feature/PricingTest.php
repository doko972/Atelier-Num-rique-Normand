<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Pricing;
use Database\Seeders\ServiceSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * Grille de tarifs professionnelle : main-d'œuvre seule, prix « à partir
 * de ». Un client qui ne voit aucun prix craint la facture et n'appelle pas.
 */
class PricingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(ServiceSeeder::class);
    }

    #[Test]
    public function un_prix_minimum_s_affiche_a_partir_de(): void
    {
        $starlink = Pricing::query()->where('slug', 'installation-starlink')->firstOrFail();

        $this->assertSame('à partir de 180 €', str_replace("\u{00A0}", ' ', $starlink->formattedAmount()));
    }

    #[Test]
    public function un_prix_rond_s_affiche_sans_centimes_et_un_prix_au_kilometre_avec(): void
    {
        $audit = Pricing::query()->where('slug', 'audit-wifi-reseau')->firstOrFail();
        $travel = Pricing::query()->where('slug', 'deplacement')->firstOrFail();

        $this->assertSame('69 €', str_replace("\u{00A0}", ' ', $audit->formattedAmount()));
        $this->assertSame('0,60 €', str_replace("\u{00A0}", ' ', $travel->formattedAmount()));
    }

    #[Test]
    public function chaque_tarif_chiffre_annonce_son_unite(): void
    {
        $sansUnite = Pricing::query()
            ->published()
            ->where('is_quote_only', false)
            ->whereNull('unit')
            ->pluck('label');

        $this->assertTrue(
            $sansUnite->isEmpty(),
            'Tarifs sans unité : '.$sansUnite->implode(', '),
        );
    }

    #[Test]
    public function la_page_des_tarifs_annonce_la_regle_du_materiel_et_de_la_tva(): void
    {
        $this->get('/tarifs')
            ->assertOk()
            ->assertSee('Installation Starlink', escape: false)
            ->assertSee('prix public', escape: false)
            ->assertSee('TVA non applicable', escape: false)
            ->assertDontSee('crédit d’impôt', escape: false)
            ->assertDontSee('Accompagnement individuel', escape: false);
    }

    #[Test]
    public function un_tarif_modifie_depuis_le_back_office_survit_au_deploiement(): void
    {
        // Sans cela, un prix corrigé en ligne reviendrait à son ancienne
        // valeur au prochain `db:seed`, sans que personne s'en aperçoive.
        $starlink = Pricing::query()->where('slug', 'installation-starlink')->firstOrFail();
        $editor = $this->userWithRole(UserRole::Admin);

        $starlink->forceFill(['amount_cents' => 20000, 'updated_by' => $editor->id])->save();

        $this->seed(ServiceSeeder::class);

        $this->assertSame(20000, Pricing::query()->where('slug', 'installation-starlink')->value('amount_cents'));
    }

    #[Test]
    public function un_tarif_jamais_touche_suit_le_catalogue(): void
    {
        $starlink = Pricing::query()->where('slug', 'installation-starlink')->firstOrFail();
        $starlink->forceFill(['amount_cents' => 20000])->save();

        $this->seed(ServiceSeeder::class);

        $this->assertSame(18000, Pricing::query()->where('slug', 'installation-starlink')->value('amount_cents'));
    }
}
