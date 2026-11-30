<?php

declare(strict_types=1);

namespace App\Support;

use App\Enums\MaterialCategory;
use App\Models\Material;

/**
 * Estimation d'un projet : matériel au prix public et main-d'œuvre en
 * fourchette.
 *
 * Une ligne peut rester sans prix (« à évaluer à l'audit ») : mieux vaut
 * l'avouer qu'afficher un chiffre faux. Le total le signale alors.
 */
final class Estimate
{
    /** @var array<int, array<string, mixed>> */
    private array $materials = [];

    /** @var array<int, array<string, mixed>> */
    private array $labour = [];

    /** @var array<int, string> */
    private array $notes = [];

    /**
     * @param  array<int, string>  $needs  besoins à cocher dans la demande de devis
     */
    public function __construct(
        public readonly string $title,
        public readonly ?string $subtitle = null,
        public readonly array $needs = [],
    ) {}

    /**
     * Ajoute du matériel du catalogue. Une famille sans matériel actif reste
     * affichée, sans prix : le client sait qu'il en faudra.
     */
    public function addMaterial(MaterialCategory $category, int $quantity, ?Material $material): self
    {
        if ($quantity <= 0) {
            return $this;
        }

        $this->materials[] = [
            'label' => $material?->name ?? $category->label(),
            'category' => $category->label(),
            'quantity' => $quantity,
            'unit' => $material?->unit,
            'unit_cents' => $material?->price_cents,
            'total_cents' => $material === null ? null : $material->price_cents * $quantity,
            'supplier' => $material?->supplier,
            'url' => $material?->purchase_url,
            'checked_on' => $material?->checked_on,
        ];

        return $this;
    }

    /**
     * Main-d'œuvre en fourchette d'heures, convertie au taux horaire.
     */
    public function addLabour(string $label, float $minHours, float $maxHours, int $hourlyCents): self
    {
        $this->labour[] = [
            'label' => $label,
            'min_cents' => (int) round($minHours * $hourlyCents),
            'max_cents' => (int) round($maxHours * $hourlyCents),
        ];

        return $this;
    }

    /**
     * Prestation au forfait : même montant en bas et en haut de fourchette.
     */
    public function addFlat(string $label, int $cents): self
    {
        $this->labour[] = ['label' => $label, 'min_cents' => $cents, 'max_cents' => $cents];

        return $this;
    }

    /**
     * Prestation impossible à chiffrer en ligne.
     */
    public function addUnpriced(string $label, string $note): self
    {
        $this->labour[] = ['label' => $label, 'unpriced' => true, 'note' => $note];

        return $this;
    }

    public function addNote(string $note): self
    {
        $this->notes[] = $note;

        return $this;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function materials(): array
    {
        return $this->materials;
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function labour(): array
    {
        return $this->labour;
    }

    /**
     * @return array<int, string>
     */
    public function notes(): array
    {
        return $this->notes;
    }

    public function materialCents(): int
    {
        return (int) array_sum(array_column($this->materials, 'total_cents'));
    }

    public function minCents(): int
    {
        return $this->materialCents() + (int) array_sum(array_column($this->labour, 'min_cents'));
    }

    public function maxCents(): int
    {
        return $this->materialCents() + (int) array_sum(array_column($this->labour, 'max_cents'));
    }

    public function hasUnpricedLabour(): bool
    {
        return in_array(true, array_column($this->labour, 'unpriced'), true);
    }

    public function hasMissingMaterial(): bool
    {
        return in_array(null, array_column($this->materials, 'total_cents'), true);
    }

    /**
     * Fourchette lisible : « 420 € à 610 € », ou un seul montant.
     */
    public function formattedRange(): string
    {
        $min = FrenchFormat::money($this->minCents());
        $max = FrenchFormat::money($this->maxCents());

        return $this->minCents() === $this->maxCents()
            ? $min
            : __('site.estimate.range', ['min' => $min, 'max' => $max]);
    }

    /**
     * Résumé en texte brut, repris dans la demande de devis.
     */
    public function summary(): string
    {
        $lines = [$this->title.($this->subtitle ? ' — '.$this->subtitle : '')];

        foreach ($this->materials as $material) {
            $lines[] = sprintf('• %d × %s', $material['quantity'], $material['label']);
        }

        foreach ($this->labour as $labour) {
            $lines[] = '• '.$labour['label'].(($labour['unpriced'] ?? false) ? ' (à évaluer à l’audit)' : '');
        }

        $lines[] = __('site.estimate.summary_total', ['range' => $this->formattedRange()]);

        return implode("\n", $lines);
    }
}
