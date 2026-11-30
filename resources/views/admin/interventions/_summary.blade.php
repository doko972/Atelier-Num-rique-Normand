{{--
    Chiffre d'affaires d'une année face aux seuils de la micro-entreprise.

    Repris sur la liste des prestations et sur la page du chiffre d'affaires :
    la même lecture partout.

    @var \App\Support\RevenueSummary $summary
--}}
@php
    use App\Support\FrenchFormat;

    $status = $summary->status();
@endphp

<section class="admin-panel" aria-labelledby="synthese-ca-{{ $summary->year }}">
    <h2 class="admin-panel__title" id="synthese-ca-{{ $summary->year }}">
        {{ __('admin.interventions.summary.title', ['year' => $summary->year]) }}
        <x-badge :variant="$summary->statusVariant()">{{ __("admin.interventions.summary.status.{$status}") }}</x-badge>
    </h2>

    @if ($status === 'empty')
        <p class="text-muted">{{ __('admin.interventions.summary.empty', ['year' => $summary->year]) }}</p>
    @else
        <div class="stat-grid" style="margin-top: 1rem">
            <div class="stat stat--success">
                <span class="stat__value">{{ FrenchFormat::money($summary->totalCents) }}</span>
                <span class="stat__label">
                    {{ __('admin.interventions.summary.total') }}
                    — {{ trans_choice('admin.interventions.summary.count', $summary->count, ['count' => $summary->count]) }},
                    {{ FrenchFormat::duration($summary->minutes) }}
                </span>
            </div>

            <div class="stat {{ $summary->vatRemainingCents() < 0 ? 'stat--alert' : '' }}">
                <span class="stat__value">{{ number_format($summary->vatUsagePercent(), 1, ',', ' ') }} %</span>
                <span class="stat__label">
                    {{ __('admin.interventions.summary.vat', ['threshold' => FrenchFormat::money($summary->vatThresholdCents())]) }}
                </span>
            </div>

            <div class="stat">
                <span class="stat__value">{{ number_format($summary->ceilingUsagePercent(), 1, ',', ' ') }} %</span>
                <span class="stat__label">
                    {{ __('admin.interventions.summary.ceiling', ['ceiling' => FrenchFormat::money($summary->ceilingCents())]) }}
                </span>
            </div>

            @if ($summary->previousYearTotalCents > 0)
                <div class="stat">
                    <span class="stat__value">{{ FrenchFormat::money($summary->previousYearTotalCents) }}</span>
                    <span class="stat__label">{{ __('admin.interventions.summary.previous', ['year' => $summary->year - 1]) }}</span>
                </div>
            @endif
        </div>

        @if ($summary->vatRemainingCents() >= 0)
            <p>{{ __('admin.interventions.summary.vat_remaining', ['amount' => FrenchFormat::money($summary->vatRemainingCents())]) }}</p>
        @endif
    @endif

    @if (in_array($status, ['warning', 'vat_exceeded', 'vat_immediate', 'ceiling'], true))
        <x-alert :variant="$summary->statusVariant()">
            <p>{{ __("admin.interventions.summary.help.{$status}") }}</p>
        </x-alert>
    @endif

    <p class="text-small text-muted">{{ __('admin.interventions.summary.thresholds_note') }}</p>
</section>
