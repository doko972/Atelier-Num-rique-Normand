<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\PartnerType;
use App\Http\Controllers\Site\OfferController;
use App\Models\PartnershipRequest;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * Offre professionnelle : WiFi et réseau, électriciens, collectivités.
 */
class ProfessionalOfferTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
        Notification::fake();
    }

    #[Test]
    public function chaque_page_d_offre_s_affiche_avec_son_titre(): void
    {
        foreach (array_keys(OfferController::ROUTES) as $page) {
            $this->get(OfferController::url($page))
                ->assertOk()
                ->assertSee(__("offers.pages.{$page}.title"), escape: false);
        }
    }

    #[Test]
    public function chaque_page_d_offre_a_un_titre_et_une_description_pour_les_moteurs(): void
    {
        foreach (array_keys(OfferController::ROUTES) as $page) {
            $this->assertNotEmpty(__("offers.pages.{$page}.meta_title"), $page);
            $this->assertLessThanOrEqual(
                170,
                mb_strlen(__("offers.pages.{$page}.meta_description")),
                "Description trop longue : {$page}",
            );
        }
    }

    #[Test]
    public function les_prix_affiches_sont_ceux_de_la_grille(): void
    {
        $this->get(route('offers.wifi.starlink'))->assertSee('à partir de 180 €', escape: false);
        $this->get(route('offers.electricians'))->assertSee('à partir de 110 €', escape: false);
        $this->get(route('offers.wifi.stone'))
            ->assertSee('69 €', escape: false)
            ->assertSee('TVA non applicable', escape: false);
    }

    #[Test]
    public function aucune_page_n_annonce_le_debouchage_de_fourreau(): void
    {
        // Prestation volontairement abandonnée.
        foreach (array_keys(OfferController::ROUTES) as $page) {
            $this->get(OfferController::url($page))->assertDontSee('débouchage', escape: false);
        }
    }

    #[Test]
    public function l_accueil_s_adresse_aux_professionnels(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Réseau, WiFi et connexion en Suisse Normande', escape: false)
            ->assertSee(route('offers.electricians'), escape: false)
            ->assertSee(route('quote.create'), escape: false)
            ->assertDontSee('Besoin d’aide avec un ordinateur', escape: false);
    }

    #[Test]
    public function le_menu_mene_aux_nouvelles_rubriques(): void
    {
        $this->get('/')
            ->assertSee(route('offers.wifi'), escape: false)
            ->assertSee(route('offers.collectivites'), escape: false)
            ->assertSee('Demander un devis', escape: false);
    }

    #[Test]
    public function le_bouton_electricien_preselectionne_le_profil(): void
    {
        $content = $this->get(route('quote.create', ['profil' => 'electrician']))
            ->assertOk()
            ->getContent();

        $this->assertMatchesRegularExpression('/value="electrician"\s+checked/', $content);
        $this->assertDoesNotMatchRegularExpression('/value="gite"\s+checked/', $content);
    }

    #[Test]
    public function un_electricien_peut_demander_un_devis_sans_adresse_electronique(): void
    {
        $this->post(route('quote.store'), [
            ...$this->antiSpamFields(),
            'organisation_type' => PartnerType::Electrician->value,
            'organisation_name' => 'Électricité Martin',
            'contact_name' => 'Paul Martin',
            'phone' => '06 12 34 56 78',
            'needs' => ['electrician_config'],
            'message' => 'Baie posée, switch administrable, trois bornes à configurer.',
            'consent' => '1',
        ])->assertRedirect(route('quote.create'));

        $quote = PartnershipRequest::query()->sole();

        $this->assertSame(PartnerType::Electrician, $quote->organisation_type);
        $this->assertNull($quote->email);
        $this->assertTrue($quote->quote_requested);
    }

    #[Test]
    public function un_proprietaire_sans_structure_prend_son_nom_comme_structure(): void
    {
        $this->post(route('quote.store'), [
            ...$this->antiSpamFields(),
            'organisation_type' => PartnerType::Homeowner->value,
            'contact_name' => 'Jeanne Leroy',
            'email' => 'jeanne@example.test',
            'needs' => ['wifi_audit', 'wifi_mesh'],
            'consent' => '1',
        ])->assertRedirect(route('quote.create'));

        $this->assertSame('Jeanne Leroy', PartnershipRequest::query()->sole()->organisation_name);
    }

    #[Test]
    public function une_demande_sans_moyen_de_contact_est_refusee(): void
    {
        $this->post(route('quote.store'), [
            ...$this->antiSpamFields(),
            'organisation_type' => PartnerType::Gite->value,
            'contact_name' => 'Jeanne Leroy',
            'needs' => ['wifi_audit'],
            'consent' => '1',
        ])->assertSessionHasErrors('phone');

        $this->assertSame(0, PartnershipRequest::query()->count());
    }

    #[Test]
    public function les_anciennes_adresses_redirigent_definitivement(): void
    {
        // Le référencement acquis par l'ancienne activité est reporté sur
        // les nouvelles pages, et un lien imprimé mène encore quelque part.
        foreach ([
            '/mes-services' => '/collectivites/ateliers-numeriques',
            '/mes-services/premiers-pas-informatique/souris-et-clavier' => '/collectivites/ateliers-numeriques',
            '/securite-et-arnaques' => '/collectivites/ateliers-numeriques',
            '/prendre-rendez-vous' => '/demande-de-devis',
            '/partenariats' => '/collectivites',
            '/plaquette' => '/',
        ] as $old => $new) {
            $this->get($old)->assertStatus(301)->assertRedirect($new);
        }
    }

    #[Test]
    public function le_plan_du_site_ne_contient_plus_les_anciennes_pages(): void
    {
        $this->get(route('sitemap'))
            ->assertOk()
            ->assertDontSee('/mes-services', escape: false)
            ->assertDontSee('/prendre-rendez-vous', escape: false);
    }

    #[Test]
    public function la_recherche_trouve_les_pages_d_offre(): void
    {
        $this->get(route('search', ['q' => 'caméra vêlage']))
            ->assertOk()
            ->assertSee('Exploitations agricoles et vidéosurveillance', escape: false);
    }

    #[Test]
    public function le_plan_du_site_contient_les_pages_d_offre(): void
    {
        $this->get(route('sitemap'))
            ->assertOk()
            ->assertSee(route('offers.wifi.link'), escape: false)
            ->assertSee(route('quote.create'), escape: false);
    }
}
