<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Passage à la grille professionnelle et fin des services à la personne.
 *
 * - Les tarifs peuvent être « à partir de » : un client qui ne voit aucun
 *   prix n'appelle pas, un forfait figé ne correspondrait à aucun chantier.
 * - Les tarifs de l'accompagnement des particuliers sont archivés, pas
 *   supprimés : ils restent consultables dans le back-office.
 * - L'éligibilité SAP et le numéro de déclaration disparaissent : sans
 *   clientèle de particuliers, la déclaration n'a plus d'objet.
 * - Les natures de prestation SAP du registre sont ramenées à « autre ».
 */
return new class extends Migration
{
    /** @var array<int, string> */
    private const array PERSONAL_PRICINGS = [
        'accompagnement-individuel',
        'forfait-decouverte',
        'forfait-cinq-seances',
        'atelier-collectif',
        'atelier-finance',
        'intervention-collectivite',
    ];

    public function up(): void
    {
        Schema::table('pricings', function (Blueprint $table): void {
            $table->boolean('is_starting_price')->default(false)->after('amount_cents');
            $table->dropColumn('sap_eligible');
        });

        DB::table('pricings')
            ->whereIn('slug', self::PERSONAL_PRICINGS)
            ->update(['status' => 'archived']);

        DB::table('site_settings')->where('key', 'sap_declaration_number')->delete();

        DB::table('interventions')
            ->whereNotIn('activity', ['audit', 'wifi', 'link', 'starlink', 'rack', 'cameras', 'electrician', 'workshop', 'other'])
            ->update(['activity' => 'other']);
    }

    public function down(): void
    {
        Schema::table('pricings', function (Blueprint $table): void {
            $table->dropColumn('is_starting_price');
            $table->boolean('sap_eligible')->default(false)->after('is_highlighted');
        });

        DB::table('pricings')
            ->whereIn('slug', self::PERSONAL_PRICINGS)
            ->update(['status' => 'published']);
    }
};
