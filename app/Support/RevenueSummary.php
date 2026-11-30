<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Chiffre d'affaires d'une année civile, face aux seuils de la
 * micro-entreprise.
 *
 * Deux seuils comptent pour une activité de services :
 *
 * - la **franchise en base de TVA** : au-delà du seuil de base, la TVA est
 *   due à partir du 1er janvier suivant ; au-delà du seuil majoré, dès le
 *   jour du dépassement ;
 * - le **plafond du régime micro** : au-delà, deux années de suite, on
 *   bascule au régime réel.
 *
 * Les montants viennent de config/site.php (`micro`), à vérifier chaque
 * année.
 */
final readonly class RevenueSummary
{
    public function __construct(
        public int $year,
        public int $totalCents,
        public int $minutes,
        public int $count,
        public int $previousYearTotalCents,
    ) {}

    public function vatThresholdCents(): int
    {
        return (int) config('site.micro.vat_threshold_cents');
    }

    public function vatIncreasedThresholdCents(): int
    {
        return (int) config('site.micro.vat_increased_threshold_cents');
    }

    public function ceilingCents(): int
    {
        return (int) config('site.micro.revenue_ceiling_cents');
    }

    /**
     * Part du seuil de franchise de TVA déjà atteinte, en %.
     */
    public function vatUsagePercent(): float
    {
        return $this->vatThresholdCents() === 0
            ? 0.0
            : round($this->totalCents * 100 / $this->vatThresholdCents(), 1);
    }

    /**
     * Ce qu'il reste à facturer avant le seuil de base. Négatif au-delà.
     */
    public function vatRemainingCents(): int
    {
        return $this->vatThresholdCents() - $this->totalCents;
    }

    public function ceilingUsagePercent(): float
    {
        return $this->ceilingCents() === 0
            ? 0.0
            : round($this->totalCents * 100 / $this->ceilingCents(), 1);
    }

    /**
     * `empty`, `ok`, `warning`, `vat_exceeded`, `vat_immediate` ou `ceiling`,
     * du moins grave au plus grave.
     */
    public function status(): string
    {
        $warning = (int) config('site.micro.warning_percent');

        return match (true) {
            $this->totalCents === 0 => 'empty',
            $this->totalCents > $this->ceilingCents() => 'ceiling',
            $this->totalCents > $this->vatIncreasedThresholdCents() => 'vat_immediate',
            $this->totalCents > $this->vatThresholdCents() => 'vat_exceeded',
            $this->vatUsagePercent() >= $warning, $this->ceilingUsagePercent() >= $warning => 'warning',
            default => 'ok',
        };
    }

    public function statusVariant(): string
    {
        return match ($this->status()) {
            'ceiling', 'vat_immediate' => 'danger',
            'vat_exceeded', 'warning' => 'warning',
            'ok' => 'success',
            default => 'neutral',
        };
    }

    public function needsAttention(): bool
    {
        return ! in_array($this->status(), ['empty', 'ok'], true);
    }
}
