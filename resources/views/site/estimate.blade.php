@extends('layouts.site')

@php
    use App\Support\FrenchFormat;

    $old = fn (string $key, mixed $default = null) => request()->query($key, $input[$key] ?? $default);
@endphp

@section('title', __('site.estimate.title'))
@section('meta_description', __('site.estimate.meta_description'))

@section('breadcrumb')
    <x-breadcrumb :items="[__('site.estimate.title') => null]" />
@endsection

@section('content')
    <div class="page-header">
        <div class="container container--narrow">
            <h1>{{ __('site.estimate.title') }}</h1>
            <p>{{ __('site.estimate.intro') }}</p>
        </div>
    </div>

    <section class="section">
        <div class="container container--narrow">
            {{-- Choix de la situation : de simples liens, utilisables sans script. --}}
            <nav aria-label="{{ __('site.estimate.title') }}">
                <ul class="btn-group" role="list">
                    @foreach (\App\Http\Controllers\Site\EstimateController::SITUATIONS as $key)
                        <li>
                            <a
                                class="btn {{ $situation === $key ? 'btn--primary' : 'btn--outline' }}"
                                href="{{ route('estimate', ['situation' => $key]) }}"
                                @if ($situation === $key) aria-current="page" @endif
                            >{{ __("site.estimate.situations.{$key}") }}</a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            <x-form-errors />

            <form method="GET" action="{{ route('estimate') }}#resultat" class="form" style="margin-top: 1.5rem">
                <input type="hidden" name="situation" value="{{ $situation }}">

                @if ($situation === 'wifi')
                    <x-field name="surface" type="number" :label="__('site.estimate.wifi.surface')" :help="__('site.estimate.wifi.surface_help')"
                        :value="$old('surface')" min="10" max="3000" required />

                    <x-field name="floors" type="number" :label="__('site.estimate.wifi.floors')" :help="__('site.estimate.wifi.floors_help')"
                        :value="$old('floors', 1)" min="1" max="6" required />

                    <x-radio-group name="access" :legend="__('site.estimate.wifi.access')" :help="__('site.estimate.wifi.access_help')"
                        :options="__('site.estimate.wifi.access_options')" :value="$old('access', 'medium')" required />

                    <div class="field">
                        <x-checkbox name="thick_walls" :label="__('site.estimate.wifi.thick_walls')" :checked="(bool) $old('thick_walls')" />
                        <x-checkbox name="outdoor" :label="__('site.estimate.wifi.outdoor')" :checked="(bool) $old('outdoor')" />
                        <x-checkbox name="existing_lines" :label="__('site.estimate.wifi.existing_lines')"
                            :description="__('site.estimate.wifi.existing_lines_help')" :checked="(bool) $old('existing_lines')" />
                        <x-checkbox name="client_drilling" :label="__('site.estimate.wifi.client_drilling')"
                            :description="__('site.estimate.wifi.client_drilling_help')" :checked="(bool) $old('client_drilling')" />
                    </div>
                @elseif ($situation === 'link')
                    <x-radio-group name="distance" :legend="__('site.estimate.link.distance')"
                        :options="__('site.estimate.link.distances')" :value="$old('distance', 'short')" required />

                    <x-radio-group name="visibility" :legend="__('site.estimate.link.visibility')"
                        :options="__('site.estimate.link.visibilities')" :value="$old('visibility', 'yes')" required />

                    <div class="field">
                        <x-checkbox name="remote_wifi" :label="__('site.estimate.link.remote_wifi')" :checked="(bool) $old('remote_wifi')" />
                    </div>
                @else
                    <x-radio-group name="mount" :legend="__('site.estimate.starlink.mount')"
                        :options="__('site.estimate.starlink.mounts')" :value="$old('mount', 'facade')" required />

                    <div class="field">
                        <x-checkbox name="has_kit" :label="__('site.estimate.starlink.has_kit')" :checked="(bool) $old('has_kit')" />
                        <x-checkbox name="failover" :label="__('site.estimate.starlink.failover')" :checked="(bool) $old('failover')" />
                    </div>
                @endif

                <div class="form__actions">
                    <button type="submit" name="calculer" value="1" class="btn btn--accent btn--lg">{{ __('site.estimate.submit') }}</button>
                </div>
            </form>
        </div>
    </section>

    @if ($estimates !== [])
        <section class="section section--surface" aria-labelledby="resultat">
            <div class="container">
                <h2 id="resultat" tabindex="-1">{{ __('site.estimate.result_title') }}</h2>

                <div class="{{ count($estimates) > 1 ? 'split' : 'container--narrow' }}" style="margin-top: 1rem">
                    @foreach ($estimates as $estimate)
                        <article class="card estimate">
                            <div class="card__body">
                                <h3 class="card__title">{{ $estimate->title }}</h3>
                                @if ($estimate->subtitle)
                                    <p class="text-muted">{{ $estimate->subtitle }}</p>
                                @endif

                                <p class="price-card__amount">{{ $estimate->formattedRange() }}</p>
                                <p class="text-small text-muted">
                                    {{ __('site.estimate.total') }}
                                    @if ($estimate->hasUnpricedLabour()) — {{ __('site.estimate.total_with_unpriced') }} @endif
                                    @if ($estimate->hasMissingMaterial()) — {{ __('site.estimate.total_with_missing') }} @endif
                                </p>

                                @if ($estimate->materials() !== [])
                                    <h4 style="margin-top: 1rem">{{ __('site.estimate.material_title') }}</h4>
                                    <ul class="stack--sm stack" role="list">
                                        @foreach ($estimate->materials() as $material)
                                            <li>
                                                <strong>{{ $material['quantity'] }} × {{ $material['label'] }}</strong><br>
                                                @if ($material['total_cents'] === null)
                                                    <span class="text-small text-muted">{{ $material['category'] }} — {{ __('site.estimate.material_missing') }}</span>
                                                @else
                                                    <span class="text-small">
                                                        {{ FrenchFormat::money($material['total_cents']) }}
                                                        ({{ FrenchFormat::money($material['unit_cents']) }} / {{ $material['unit'] }})
                                                        @if ($material['url'])
                                                            — <a href="{{ $material['url'] }}" rel="noopener noreferrer" target="_blank">{{ $material['supplier'] ?: __('site.estimate.buy') }}<span class="visually-hidden"> ({{ __('site.common.new_window') }})</span></a>
                                                        @elseif ($material['supplier'])
                                                            — {{ $material['supplier'] }}
                                                        @endif
                                                    </span>
                                                    <br><span class="text-small text-muted">{{ __('site.estimate.price_checked', ['date' => FrenchFormat::shortDate($material['checked_on'])]) }}</span>
                                                @endif
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif

                                <h4 style="margin-top: 1rem">{{ __('site.estimate.labour_title') }}</h4>
                                <ul class="stack--sm stack" role="list">
                                    @foreach ($estimate->labour() as $labour)
                                        <li>
                                            {{ $labour['label'] }} :
                                            @if ($labour['unpriced'] ?? false)
                                                <strong>{{ __('site.estimate.unpriced') }}</strong><br>
                                                <span class="text-small text-muted">{{ $labour['note'] }}</span>
                                            @elseif ($labour['min_cents'] === $labour['max_cents'])
                                                <strong>{{ FrenchFormat::money($labour['min_cents']) }}</strong>
                                            @else
                                                <strong>{{ __('site.estimate.range', ['min' => FrenchFormat::money($labour['min_cents']), 'max' => FrenchFormat::money($labour['max_cents'])]) }}</strong>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>

                                @foreach ($estimate->notes() as $note)
                                    <p class="text-small" style="margin-top: 0.75rem">{{ $note }}</p>
                                @endforeach
                            </div>
                        </article>
                    @endforeach
                </div>

                <p class="text-small text-muted" style="margin-top: 1.5rem">{{ __('site.estimate.disclaimer') }}</p>
            </div>
        </section>

        <section class="section section--secondary" aria-labelledby="suite">
            <div class="container container--narrow">
                <h2 id="suite">{{ __('site.estimate.next_title') }}</h2>
                <p>{{ __('site.estimate.next_text') }}</p>

                <p class="btn-group">
                    <a class="btn btn--accent btn--lg" href="{{ route('quote.create', ['estimation' => 1]) }}">{{ __('site.estimate.next_cta') }}</a>
                </p>

                <x-phone-cta :text="__('site.quote.phone_text')" :subject="__('site.estimate.title')" />
            </div>
        </section>
    @endif
@endsection
