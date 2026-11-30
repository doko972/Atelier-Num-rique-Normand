<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\InterventionActivity;
use App\Models\Intervention;
use App\Support\RevenueSummary;

/**
 * Chiffre d'affaires tiré du registre des prestations.
 *
 * Sert à deux choses : voir venir les seuils de la micro-entreprise, et
 * avoir sous la main les montants à déclarer à l'URSSAF chaque mois ou
 * chaque trimestre.
 */
class RevenueService
{
    public function yearSummary(int $year): RevenueSummary
    {
        $totals = fn (int $year) => Intervention::query()
            ->inYear($year)
            ->selectRaw('COALESCE(SUM(amount_cents), 0) as cents, COALESCE(SUM(duration_minutes), 0) as minutes, COUNT(*) as total')
            ->first();

        $current = $totals($year);

        return new RevenueSummary(
            year: $year,
            totalCents: (int) $current->cents,
            minutes: (int) $current->minutes,
            count: (int) $current->total,
            previousYearTotalCents: (int) $totals($year - 1)->cents,
        );
    }

    /**
     * Mois par mois, de janvier à décembre.
     *
     * @return array<int, array{cents: int, minutes: int, count: int}>
     */
    public function monthlyBreakdown(int $year): array
    {
        $months = array_fill_keys(range(1, 12), ['cents' => 0, 'minutes' => 0, 'count' => 0]);

        Intervention::query()
            ->inYear($year)
            ->get(['performed_on', 'amount_cents', 'duration_minutes'])
            ->each(function (Intervention $intervention) use (&$months): void {
                $month = $intervention->performed_on->month;
                $months[$month]['cents'] += $intervention->amount_cents;
                $months[$month]['minutes'] += $intervention->duration_minutes;
                $months[$month]['count']++;
            });

        return $months;
    }

    /**
     * Trimestre par trimestre, pour une déclaration trimestrielle.
     *
     * @return array<int, array{cents: int, minutes: int, count: int}>
     */
    public function quarterlyBreakdown(int $year): array
    {
        $quarters = array_fill_keys(range(1, 4), ['cents' => 0, 'minutes' => 0, 'count' => 0]);

        foreach ($this->monthlyBreakdown($year) as $month => $totals) {
            $quarter = intdiv($month - 1, 3) + 1;

            foreach ($totals as $key => $value) {
                $quarters[$quarter][$key] += $value;
            }
        }

        return $quarters;
    }

    /**
     * Ce que rapporte chaque nature de prestation sur l'année, de la plus
     * rémunératrice à la moins rémunératrice.
     *
     * @return array<string, array{activity: InterventionActivity, cents: int, minutes: int, count: int}>
     */
    public function byActivity(int $year): array
    {
        return Intervention::query()
            ->inYear($year)
            ->get(['activity', 'amount_cents', 'duration_minutes'])
            ->groupBy(fn (Intervention $intervention): string => $intervention->activity->value)
            ->map(fn ($rows, string $activity): array => [
                'activity' => InterventionActivity::from($activity),
                'cents' => (int) $rows->sum('amount_cents'),
                'minutes' => (int) $rows->sum('duration_minutes'),
                'count' => $rows->count(),
            ])
            ->sortByDesc('cents')
            ->all();
    }

    /**
     * Années pour lesquelles au moins une prestation existe, plus l'année
     * en cours.
     *
     * @return array<int, int>
     */
    public function availableYears(): array
    {
        $first = Intervention::query()->min('performed_on');
        $start = $first === null ? (int) now()->year : (int) substr((string) $first, 0, 4);

        return range((int) now()->year, min($start, (int) now()->year));
    }
}
