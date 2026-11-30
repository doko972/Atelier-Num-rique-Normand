<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\SiteSetting;
use App\Services\SettingsService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * Boutons « écrivez-moi » : WhatsApp et SMS, avec un message prérempli.
 *
 * Un message accompagné de photos se traite entre deux chantiers ; un appel
 * passé pendant une intervention est un appel manqué.
 */
class MessageButtonsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    protected function setWhatsapp(string $number): void
    {
        SiteSetting::query()->where('key', 'whatsapp_number')->update(['value' => $number]);
        app(SettingsService::class)->flush();
    }

    #[Test]
    public function sans_numero_whatsapp_le_bouton_n_apparait_pas(): void
    {
        $this->get('/demande-de-devis')
            ->assertOk()
            ->assertDontSee('data-contact="whatsapp"', escape: false)
            ->assertSee('data-contact="sms"', escape: false);
    }

    #[Test]
    public function le_numero_whatsapp_est_converti_au_format_international(): void
    {
        $this->setWhatsapp('07 12 34 56 78');

        $this->assertStringStartsWith('https://wa.me/33712345678', app(SettingsService::class)->whatsappLink());
    }

    #[Test]
    public function un_numero_deja_international_est_respecte(): void
    {
        $this->setWhatsapp('+33 7 12 34 56 78');

        $this->assertSame('https://wa.me/33712345678', app(SettingsService::class)->whatsappLink());
    }

    #[Test]
    public function le_message_prerempli_reprend_le_sujet_de_la_page(): void
    {
        $this->setWhatsapp('0712345678');

        $content = $this->get(route('offers.wifi.starlink'))->assertOk()->getContent();

        $this->assertStringContainsString('data-contact="whatsapp"', $content);
        $this->assertStringContainsString('au sujet de « Starlink et secours internet »', html_entity_decode($content));
        // Le numéro WhatsApp n'est pas plus écrit en clair que l'autre.
        $this->assertStringNotContainsString('33712345678', $content);
    }

    #[Test]
    public function la_barre_mobile_propose_d_ecrire_avant_d_appeler(): void
    {
        $this->setWhatsapp('0712345678');

        $content = $this->get('/')->assertOk()->getContent();
        $bar = substr($content, strpos($content, 'class="call-bar'));

        $this->assertLessThan(strpos($bar, 'data-contact="tel"'), strpos($bar, 'data-contact="whatsapp"'));
        $this->assertLessThan(strpos($bar, 'data-contact="tel"'), strpos($bar, 'data-contact="sms"'));
    }

    #[Test]
    public function le_site_ne_promet_plus_une_reponse_immediate(): void
    {
        $this->assertStringNotContainsString('Je réponds au téléphone en ce moment', __('site.call.open'));
    }
}
