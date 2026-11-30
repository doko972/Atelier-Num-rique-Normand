<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\MaterialCategory;
use App\Models\Material;
use App\Services\Estimator;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * Simulateur de devis.
 *
 * Les prix du catalogue sont fictifs : seules les règles sont vérifiées.
 */
class EstimatorTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);

        config([
            'site.estimator.wifi_m2_per_access_point' => 50,
            'site.estimator.wifi_m2_per_access_point_thick_walls' => 35,
            'site.estimator.access_point_minutes' => 45,
            'site.estimator.network_setup_minutes' => 60,
            'site.estimator.cabling_hours' => ['easy' => [0.5, 1.5], 'medium' => [1.0, 3.0]],
        ]);

        foreach ([
            MaterialCategory::IndoorAccessPoint->value => 10000,
            MaterialCategory::Switch->value => 5000,
            MaterialCategory::PoeInjector->value => 2000,
            MaterialCategory::Cable->value => 3000,
            MaterialCategory::MeshKit->value => 8000,
            MaterialCategory::RadioBridge->value => 15000,
        ] as $category => $cents) {
            Material::create([
                'name' => 'Matériel d’essai '.$category,
                'category' => $category,
                'price_cents' => $cents,
                'unit' => 'pièce',
                'supplier' => 'Vendeur d’essai',
                'purchase_url' => 'https://example.test/'.$category,
            ]);
        }
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    protected function wifiInput(array $overrides = []): array
    {
        return [
            'surface' => 120,
            'floors' => 1,
            'thick_walls' => false,
            'outdoor' => false,
            'access' => 'easy',
            'client_drilling' => false,
            'existing_lines' => false,
            ...$overrides,
        ];
    }

    #[Test]
    public function une_borne_couvre_cinquante_metres_carres(): void
    {
        $this->assertSame(3, app(Estimator::class)->wifi($this->wifiInput(['surface' => 120]))['access_points']);
        $this->assertSame(2, app(Estimator::class)->wifi($this->wifiInput(['surface' => 100]))['access_points']);
    }

    #[Test]
    public function les_murs_epais_demandent_plus_de_bornes(): void
    {
        $this->assertSame(4, app(Estimator::class)->wifi($this->wifiInput(['surface' => 120, 'thick_walls' => true]))['access_points']);
    }

    #[Test]
    public function il_faut_au_moins_une_borne_par_niveau(): void
    {
        $this->assertSame(3, app(Estimator::class)->wifi($this->wifiInput(['surface' => 60, 'floors' => 3]))['access_points']);
    }

    #[Test]
    public function l_estimation_cablee_additionne_materiel_et_main_d_oeuvre(): void
    {
        // 100 m² : 2 bornes (200 €), un switch (50 €), du câble (30 €).
        // Main-d'œuvre à 55 €/h : 2 × 45 min de pose, 1 h de réglage, et
        // une borne à câbler en accès facile (0,5 h à 1,5 h).
        $wired = app(Estimator::class)->wifi($this->wifiInput(['surface' => 100]))['wired'];

        $this->assertSame(28000, $wired->materialCents());
        $this->assertSame(28000 + 8250 + 5500 + 2750, $wired->minCents());
        $this->assertSame(28000 + 8250 + 5500 + 8250, $wired->maxCents());
    }

    #[Test]
    public function un_acces_difficile_n_est_pas_chiffre_en_ligne(): void
    {
        $wired = app(Estimator::class)->wifi($this->wifiInput(['access' => 'hard']))['wired'];

        $this->assertTrue($wired->hasUnpricedLabour());
    }

    #[Test]
    public function percer_soi_meme_rend_le_cablage_chiffrable(): void
    {
        $wired = app(Estimator::class)->wifi($this->wifiInput(['access' => 'hard', 'client_drilling' => true]))['wired'];

        $this->assertFalse($wired->hasUnpricedLabour());
    }

    #[Test]
    public function le_scenario_sans_travaux_ne_prevoit_aucun_cablage(): void
    {
        $wireless = app(Estimator::class)->wifi($this->wifiInput(['access' => 'hard']))['wireless'];

        $this->assertFalse($wireless->hasUnpricedLabour());
        $this->assertSame(3, $wireless->materials()[0]['quantity']);
    }

    #[Test]
    public function un_materiel_absent_du_catalogue_reste_affiche_sans_prix(): void
    {
        $wired = app(Estimator::class)->wifi($this->wifiInput(['outdoor' => true]))['wired'];

        // Aucune borne extérieure n'est au catalogue d'essai.
        $this->assertTrue($wired->hasMissingMaterial());
    }

    #[Test]
    public function une_liaison_sans_visibilite_se_decide_a_l_audit(): void
    {
        $link = app(Estimator::class)->link(['distance' => 'short', 'visibility' => 'no', 'remote_wifi' => false]);

        $this->assertTrue($link->hasUnpricedLabour());
        $this->assertSame([], $link->materials());
    }

    #[Test]
    public function une_liaison_visible_prevoit_un_pont_radio(): void
    {
        $link = app(Estimator::class)->link(['distance' => 'medium', 'visibility' => 'yes', 'remote_wifi' => true]);

        $this->assertSame(15000 + 10000, $link->materialCents());
    }

    #[Test]
    public function le_forfait_starlink_vient_de_la_grille_de_tarifs(): void
    {
        $starlink = app(Estimator::class)->starlink(['mount' => 'facade', 'has_kit' => true, 'failover' => false]);

        $this->assertSame(18000, $starlink->labour()[0]['min_cents']);
    }

    #[Test]
    public function la_page_affiche_les_deux_scenarios(): void
    {
        $this->get(route('estimate', [
            'situation' => 'wifi',
            'surface' => 120,
            'floors' => 2,
            'access' => 'medium',
            'calculer' => 1,
        ]))
            ->assertOk()
            ->assertSee('Câblé : la meilleure performance', escape: false)
            ->assertSee('Sans travaux : rien à percer', escape: false)
            ->assertSee('https://example.test/indoor_access_point', escape: false)
            ->assertSee('Estimation indicative', escape: false);
    }

    #[Test]
    public function l_estimation_preremplit_la_demande_d_audit(): void
    {
        $this->get(route('estimate', ['situation' => 'link', 'distance' => 'short', 'visibility' => 'yes', 'calculer' => 1]));

        $this->get(route('quote.create', ['estimation' => 1]))
            ->assertOk()
            ->assertSee('j’ai fait une estimation sur votre site', escape: false)
            ->assertSee('Liaison entre bâtiments', escape: false);
    }

    #[Test]
    public function une_reponse_invalide_est_refusee(): void
    {
        $this->get(route('estimate', ['situation' => 'wifi', 'surface' => 3, 'floors' => 1, 'access' => 'easy', 'calculer' => 1]))
            ->assertSessionHasErrors('surface');
    }

    #[Test]
    public function la_page_est_atteignable_depuis_les_offres_et_les_tarifs(): void
    {
        $this->get(route('offers.wifi.stone'))->assertSee(route('estimate', ['situation' => 'wifi']), escape: false);
        $this->get(route('pricing'))->assertSee(route('estimate'), escape: false);
    }
}
