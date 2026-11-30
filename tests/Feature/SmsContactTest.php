<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Http\Controllers\Site\OfferController;
use App\Models\PracticalGuide;
use App\Services\SettingsService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * Le numéro de téléphone n'est jamais écrit en clair dans les pages.
 *
 * Ni dans le texte, ni dans un lien `tel:` ou `sms:`, ni dans les données
 * structurées : c'est là que les robots collecteurs le cherchent. Les
 * boutons le reconstituent au clic, et mènent au formulaire de contact sans
 * JavaScript.
 */
class SmsContactTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    /**
     * @return array<int, string>
     */
    protected function publicPages(): array
    {
        return [
            '/',
            '/contact',
            '/demande-de-devis',
            '/tarifs',
            '/a-propos',
            '/mentions-legales',
            '/questions-frequentes',
            OfferController::url('wifi_starlink'),
            OfferController::url('electricians'),
            route('resources.guide.print', PracticalGuide::query()->published()->firstOrFail()),
        ];
    }

    #[Test]
    public function le_numero_n_apparait_dans_aucune_page(): void
    {
        foreach ($this->publicPages() as $uri) {
            $content = $this->get($uri)->assertOk()->getContent();

            foreach (['0616602898', '06 16 60 28 98', '06.16.60.28.98', '33616602898', 'tel:0', 'sms:0'] as $form) {
                $this->assertStringNotContainsString($form, $content, "Le numéro apparaît sur {$uri} ({$form}).");
            }
        }
    }

    #[Test]
    public function les_boutons_reconstituent_le_bon_numero(): void
    {
        $key = app(SettingsService::class)->contactKey('tel');

        // Même décodage que le script : base 64, puis chiffres remis à l'endroit.
        $this->assertSame('0616602898', strrev(base64_decode($key)));

        $this->get('/contact')
            ->assertSee('data-contact-key="'.$key.'"', escape: false);
    }

    #[Test]
    public function sans_javascript_les_boutons_menent_au_formulaire_de_contact(): void
    {
        $this->get('/')
            ->assertSee('href="'.route('contact.create').'"', escape: false)
            ->assertSee('data-contact="tel"', escape: false);
    }

    #[Test]
    public function l_appel_et_l_ecrit_sont_proposes_a_cote_des_formulaires(): void
    {
        foreach (['/contact', '/demande-de-devis'] as $uri) {
            $this->get($uri)
                ->assertOk()
                ->assertSee('data-contact="tel"', escape: false)
                ->assertSee('data-contact="sms"', escape: false);
        }
    }

    #[Test]
    public function les_donnees_structurees_ne_publient_pas_le_numero(): void
    {
        $this->get('/')->assertDontSee('"telephone"', escape: false);
    }
}
