<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Admin\Field;
use App\Enums\MaterialCategory;
use App\Models\Material;

/**
 * Catalogue du matériel conseillé, qui alimente le simulateur de devis.
 */
class MaterialController extends AbstractResourceController
{
    protected function modelClass(): string
    {
        return Material::class;
    }

    protected function routeKey(): string
    {
        return 'materials';
    }

    protected function defaultSort(): string
    {
        return 'category';
    }

    /**
     * @return array{title: string, singular: string, plural: string, intro: string}
     */
    protected function labels(): array
    {
        return [
            'title' => 'Matériel conseillé',
            'singular' => 'le matériel',
            'plural' => 'matériels',
            'intro' => 'Le matériel que vous installez réellement, au prix public constaté chez le vendeur. Le simulateur de devis s’en sert : un prix non revérifié depuis trois mois est signalé au tableau de bord. Liens simples vers le vendeur, sans affiliation : vous annoncez ne prendre aucune marge sur le matériel.',
        ];
    }

    /**
     * @return array<int, Field>
     */
    protected function fields(): array
    {
        return [
            Field::text('name', 'Nom', ['required', 'string', 'max:150'],
                'Tel que le client le cherchera chez le vendeur. Exemple : « Borne WiFi 6 intérieure PoE ».')
                ->listed()
                ->searchable(),
            Field::select('category', 'Famille', MaterialCategory::options(), ['required'],
                'Le simulateur choisit le matériel par famille.')
                ->listed(),
            Field::text('reference', 'Marque et référence', ['nullable', 'string', 'max:150'],
                'Exemple : « TP-Link EAP650 ».')
                ->searchable(),
            Field::number('price_cents', 'Prix public en centimes', ['required', 'integer', 'min:0', 'max:10000000'],
                'Toutes taxes comprises, tel qu’affiché chez le vendeur. Exemple : 8990 pour 89,90 €.')
                ->listed('money'),
            Field::text('unit', 'Unité', ['required', 'string', 'max:40'],
                'Exemple : « pièce », « mètre », « lot de 10 ».'),
            Field::text('supplier', 'Vendeur', ['nullable', 'string', 'max:100'],
                'Exemple : « LDLC », « Leroy Merlin », « site du fabricant ».')
                ->searchable(),
            Field::url('purchase_url', 'Lien d’achat', ['nullable', 'url', 'max:500']),
            Field::date('checked_on', 'Prix vérifié le', ['nullable', 'date', 'before_or_equal:today'],
                'Se met à jour tout seul quand vous modifiez le prix.')
                ->listed(),
            Field::boolean('is_active', 'Proposé dans le simulateur', default: true),
            Field::textarea('notes', 'Remarques internes', ['nullable', 'string', 'max:1000'],
                'Pour vous seulement : compatibilité, retours de chantier, alternative en cas de rupture.', rows: 3),
            Field::number('position', 'Ordre dans sa famille'),
        ];
    }
}
