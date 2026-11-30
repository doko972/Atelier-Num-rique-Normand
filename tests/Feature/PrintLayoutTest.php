<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\PracticalGuide;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

/**
 * Gabarit des documents imprimables : les fiches pratiques remises aux
 * participants des ateliers.
 *
 * La barre d'outils et la feuille partagent la même largeur : un bouton
 * décalé par rapport au document sur lequel il agit trahit un assemblage
 * approximatif.
 *
 * La plaquette A5 et la présentation imprimable de l'ancienne activité ont
 * été retirées en novembre 2026.
 */
class PrintLayoutTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    protected function printableGuide(): string
    {
        return route('resources.guide.print', PracticalGuide::query()->published()->firstOrFail());
    }

    #[Test]
    public function une_fiche_pratique_declare_son_format(): void
    {
        $this->get($this->printableGuide())
            ->assertOk()
            ->assertSee('print-page--a4', escape: false)
            ->assertSee('print-sheet', escape: false);
    }

    #[Test]
    public function la_barre_d_outils_et_la_feuille_partagent_le_meme_conteneur(): void
    {
        $content = $this->get($this->printableGuide())->assertOk()->getContent();

        $page = strpos($content, 'print-page--a4');
        $toolbar = strpos($content, 'print-toolbar');
        $sheet = strpos($content, 'print-sheet');

        $this->assertNotFalse($toolbar, 'La barre d’outils est absente.');
        $this->assertNotFalse($sheet, 'La feuille est absente.');

        // Les deux sont bien à l'intérieur du même bloc, dans cet ordre.
        $this->assertLessThan($toolbar, $page);
        $this->assertLessThan($sheet, $toolbar);
    }

    #[Test]
    public function la_barre_d_outils_ne_s_imprime_pas(): void
    {
        $this->get($this->printableGuide())
            ->assertOk()
            ->assertSee('class="print-toolbar no-print"', escape: false);
    }
}
