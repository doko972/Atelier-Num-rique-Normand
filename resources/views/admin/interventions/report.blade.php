@extends('layouts.admin')

@php
    use App\Support\FrenchFormat;
@endphp

@section('title', __('admin.interventions.report.title', ['year' => $year]))

@section('content')
    <div class="admin-page-header">
        <div>
            <h1>{{ __('admin.interventions.report.title', ['year' => $year]) }}</h1>
            <p>{{ __('admin.interventions.report.intro') }}</p>
        </div>

        <div class="btn-group">
            <a class="btn btn--outline" href="{{ route('admin.interventions.index', ['annee' => $year]) }}">
                {{ __('admin.interventions.report.list_link') }}
            </a>

            @can('export', \App\Models\Intervention::class)
                <a class="btn btn--primary" href="{{ route('admin.interventions.report.export', ['annee' => $year]) }}">
                    {{ __('admin.interventions.report.export') }}
                </a>
            @endcan
        </div>
    </div>

    <div class="admin-panel">
        <form method="GET" action="{{ route('admin.interventions.report') }}" class="filters">
            <x-field
                name="annee"
                type="select"
                :label="__('admin.interventions.filters.year')"
                :options="collect($years)->mapWithKeys(fn (int $y) => [$y => (string) $y])->all()"
                :value="$year"
            />

            <div class="field">
                <button type="submit" class="btn btn--primary">{{ __('admin.common.filter') }}</button>
            </div>
        </form>
    </div>

    @include('admin.interventions._summary', ['summary' => $summary])

    <div class="split">
        {{-- ============ Mois par mois ============ --}}
        <section class="admin-panel" aria-labelledby="mois">
            <h2 class="admin-panel__title" id="mois">{{ __('admin.interventions.report.months_title') }}</h2>

            <div class="table-wrap" style="margin-top: 0.75rem">
                <table class="table">
                    <caption class="visually-hidden">{{ __('admin.interventions.report.months_title') }}</caption>
                    <thead>
                        <tr>
                            <th scope="col">{{ __('admin.interventions.report.period') }}</th>
                            <th scope="col">{{ __('admin.interventions.report.revenue') }}</th>
                            <th scope="col">{{ __('admin.interventions.report.hours') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($months as $month => $totals)
                            <tr>
                                <th scope="row">
                                    {{ ucfirst(now()->setDate($year, $month, 1)->locale('fr')->isoFormat('MMMM')) }}
                                </th>
                                <td>{{ FrenchFormat::money($totals['cents']) }}</td>
                                <td>{{ FrenchFormat::duration($totals['minutes']) }}</td>
                            </tr>

                            @if ($month % 3 === 0)
                                @php $quarter = $quarters[intdiv($month, 3)]; @endphp
                                <tr>
                                    <th scope="row">
                                        <strong>{{ __('admin.interventions.report.quarter', ['number' => intdiv($month, 3)]) }}</strong>
                                    </th>
                                    <td><strong>{{ FrenchFormat::money($quarter['cents']) }}</strong></td>
                                    <td><strong>{{ FrenchFormat::duration($quarter['minutes']) }}</strong></td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>

            <p class="text-small text-muted" style="margin-top: 0.75rem">{{ __('admin.interventions.report.urssaf_help') }}</p>
        </section>

        {{-- ============ Par nature ============ --}}
        <section class="admin-panel" aria-labelledby="natures">
            <h2 class="admin-panel__title" id="natures">{{ __('admin.interventions.report.activities_title') }}</h2>

            @if ($activities === [])
                <p class="text-muted">{{ __('admin.interventions.empty') }}</p>
            @else
                <div class="table-wrap" style="margin-top: 0.75rem">
                    <table class="table">
                        <caption class="visually-hidden">{{ __('admin.interventions.report.activities_title') }}</caption>
                        <thead>
                            <tr>
                                <th scope="col">{{ __('admin.interventions.columns.activity') }}</th>
                                <th scope="col">{{ __('admin.interventions.report.revenue') }}</th>
                                <th scope="col">{{ __('admin.interventions.report.hourly') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($activities as $row)
                                <tr>
                                    <th scope="row">
                                        {{ $row['activity']->label() }}
                                        <span class="text-small text-muted">({{ $row['count'] }})</span>
                                    </th>
                                    <td>{{ FrenchFormat::money($row['cents']) }}</td>
                                    {{-- Ce que rapporte réellement une heure, selon la nature :
                                         c'est là qu'on voit les prestations à pousser. --}}
                                    <td>{{ $row['minutes'] > 0 ? FrenchFormat::money(intdiv($row['cents'] * 60, $row['minutes'])) : '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </div>
@endsection
