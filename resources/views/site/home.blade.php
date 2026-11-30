@extends('layouts.site')

@php
    use App\Http\Controllers\Site\OfferController;

    $settings = app(\App\Services\SettingsService::class);
@endphp

{{--
    La description destinée aux moteurs est un champ distinct du sous-titre
    affiché : l'une doit nommer le métier et la commune, l'autre s'adresser
    à la personne qui vient d'arriver. Les confondre obligeait à sacrifier
    l'une des deux.
--}}
@section('title', $settings->string('site_tagline'))
@section('meta_description', $settings->string('meta_description'))

@push('head')
    {{-- Données structurées : service local (codex §29) --}}
    <x-structured-data :data="\App\Support\StructuredData::professionalService($settings, $municipalities)" />
@endpush

@section('content')

    {{-- ===================== Héro ===================== --}}
    <section class="hero">
        <div class="hero__inner">
            <div>
                <h1 class="hero__title">{{ $settings->string('home_hero_title') }}</h1>

                <p class="hero__subtitle">{{ $settings->string('home_hero_subtitle') }}</p>

                <div class="hero__actions">
                    <a class="btn btn--accent btn--lg" href="{{ route('quote.create') }}">
                        {{ __('site.cta.quote') }}
                    </a>

                    {{-- Le positionnement le plus singulier du service : un
                         électricien doit se savoir concerné dès l'arrivée. --}}
                    <a class="btn btn--primary btn--lg" href="{{ route('offers.electricians') }}">
                        {{ __('site.home.actions_electrician') }}
                    </a>

                    @if ($settings->hasPhone())
                        <x-contact-link channel="tel" class="btn btn--outline btn--lg">
                            <x-icon name="telephone" class="btn__icon" />
                            {{ __('site.call.me') }}
                        </x-contact-link>
                    @endif
                </div>
            </div>

            <div>
                <ul class="check-list check-list--yes hero__pledges" role="list">
                    @foreach (__('site.home.pledges') as $pledge)
                        <li>
                            {{-- Une seule boîte : la liste est en flex, et un
                                 texte nu s'alignerait à côté du titre. --}}
                            <span>
                                <strong>{{ $pledge['title'] }}</strong><br>
                                {{ $pledge['text'] }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- ===================== Situations ===================== --}}
    <section class="section" aria-labelledby="titre-situations">
        <div class="container">
            <div class="section__header">
                <h2 id="titre-situations">{{ __('site.home.offers_title') }}</h2>
                <p>{{ __('site.home.offers_intro') }}</p>
            </div>

            <ul class="grid" role="list">
                @foreach (__('offers.pages.wifi.children') as $key)
                    <li class="card card--linked">
                        <div class="card__body">
                            <x-icon :name="OfferController::ICONS[$key]" class="card__icon" />
                            <h3 class="card__title">
                                <a class="card__link" href="{{ OfferController::url($key) }}">{{ __("offers.pages.{$key}.title") }}</a>
                            </h3>
                            <p>{{ __("offers.pages.{$key}.card") }}</p>
                        </div>
                    </li>
                @endforeach
            </ul>

            <p class="section__footer">
                <a class="btn btn--accent btn--lg" href="{{ route('estimate') }}">{{ __('site.estimate.title') }}</a>
            </p>
        </div>
    </section>

    {{-- ===================== Électriciens ===================== --}}
    <section class="section section--primary" aria-labelledby="titre-electriciens">
        <div class="container container--narrow">
            <h2 id="titre-electriciens">{{ __('site.home.electricians_title') }}</h2>
            <p>{{ __('site.home.electricians_text') }}</p>

            <p class="btn-group">
                <a class="btn btn--accent btn--lg" href="{{ route('offers.electricians') }}">
                    {{ __('site.home.electricians_cta') }}
                </a>
            </p>
        </div>
    </section>

    {{-- ===================== Collectivités ===================== --}}
    <section class="section section--surface" aria-labelledby="titre-collectivites">
        <div class="container">
            <div class="split">
                <div class="stack">
                    <h2 id="titre-collectivites">{{ __('site.home.collectivites_title') }}</h2>
                    <p>{{ __('site.home.collectivites_text') }}</p>

                    <p>
                        <a class="btn btn--outline btn--lg" href="{{ route('offers.collectivites') }}">
                            {{ __('site.home.collectivites_cta') }}
                        </a>
                    </p>
                </div>

                @if ($workshops->isNotEmpty())
                    <div class="stack">
                        <h3>{{ __('site.home.workshops_title') }}</h3>
                        <p class="text-small text-muted">{{ __('site.home.workshops_intro') }}</p>

                        <ul role="list" class="stack--sm stack">
                            @foreach ($workshops as $workshop)
                                <li>
                                    <a href="{{ route('workshops.show', $workshop) }}">{{ $workshop->title }}</a>
                                    <span class="text-small text-muted">
                                        — {{ \App\Support\FrenchFormat::shortDate($workshop->date) }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>

                        <p><a href="{{ route('workshops.index') }}">{{ __('site.home.workshops_all') }}</a></p>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- ===================== Zone d'intervention ===================== --}}
    <section class="section" aria-labelledby="titre-zone">
        <div class="container">
            <div class="split">
                <div class="stack">
                    <h2 id="titre-zone">{{ __('site.home.coverage_title') }}</h2>
                    <p>{{ __('site.home.coverage_text') }}</p>
                </div>

                @if ($municipalities->isNotEmpty())
                    <ul class="coverage" role="list">
                        @foreach ($municipalities as $municipality)
                            <li class="coverage__item">{{ $municipality->name }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </section>

    {{-- ===================== Recherche ===================== --}}
    <section class="section section--tight section--surface" aria-labelledby="titre-recherche">
        <div class="container container--narrow">
            <h2 id="titre-recherche" class="visually-hidden">{{ __('site.search.title') }}</h2>

            @include('partials.search-form', ['id' => 'recherche-accueil'])
        </div>
    </section>

    {{-- ===================== Partenaires ===================== --}}
    @if ($partners->isNotEmpty())
        <section class="section" aria-labelledby="titre-partenaires">
            <div class="container">
                <div class="section__header section__header--center">
                    <h2 id="titre-partenaires">{{ __('site.home.partners_title') }}</h2>
                </div>

                <ul class="partner-list" role="list">
                    @foreach ($partners as $partner)
                        <li class="partner-list__item">
                            @if ($partner->logo_path)
                                <img
                                    class="partner-list__logo"
                                    src="{{ \Illuminate\Support\Facades\Storage::url($partner->logo_path) }}"
                                    alt="{{ $partner->logo_alt ?: $partner->name }}"
                                    loading="lazy"
                                >
                            @else
                                {{ $partner->name }}
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    {{-- ===================== Dernier appel à l'action ===================== --}}
    <section class="home-cta">
        <div class="container">
            <h2>{{ __('site.cta.final_title') }}</h2>
            <p>{{ $settings->string('home_final_cta') }}</p>

            @if ($settings->hasPhone())
                <x-contact-link channel="tel" class="home-phone">
                    <x-icon name="telephone" width="32" height="32" />
                    {{ __('site.call.me') }}
                </x-contact-link>
            @endif

            <div class="home-cta__actions">
                <a class="btn btn--outline btn--lg" href="{{ route('quote.create') }}">
                    {{ __('site.cta.quote') }}
                </a>
                <a class="btn btn--outline btn--lg" href="{{ route('contact.create') }}">
                    {{ __('site.cta.contact') }}
                </a>
            </div>
        </div>
    </section>

@endsection
