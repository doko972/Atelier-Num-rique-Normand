{{--
    Page d'offre, construite à partir de lang/fr/offers.php.

    Ordre de lecture voulu : la situation du client d'abord (il doit s'y
    reconnaître), puis ce que je fais, le prix, la méthode, les questions,
    et enfin la demande de devis.
--}}
@extends('layouts.site')

@section('title', $offer['meta_title'])
@section('meta_description', $offer['meta_description'])

@section('breadcrumb')
    <x-breadcrumb :items="$parent ? [$parent['title'] => $parent['url'], $offer['title'] => null] : [$offer['title'] => null]" />
@endsection

@section('content')
    <div class="page-header">
        <div class="container">
            <h1>{{ $offer['title'] }}</h1>
            @foreach ((array) $offer['lead'] as $paragraph)
                <p>{{ $paragraph }}</p>
            @endforeach

            <p class="offer__actions btn-group">
                <a class="btn btn--accent btn--lg" href="{{ $quoteUrl }}">{{ __('offers.common.cta_quote') }}</a>

                @if ($estimateUrl)
                    <a class="btn btn--outline-light btn--lg" href="{{ $estimateUrl }}">{{ __('site.estimate.title') }}</a>
                @endif
            </p>
        </div>
    </div>

    {{-- ============ Sous-pages (pages de rubrique) ============ --}}
    @if ($children !== [])
        <section class="section" aria-labelledby="sous-pages">
            <div class="container">
                <h2 id="sous-pages" class="visually-hidden">{{ __('offers.common.children_title') }}</h2>

                <ul class="grid" role="list">
                    @foreach ($children as $child)
                        <li class="card card--linked">
                            <div class="card__body">
                                <x-icon :name="$child['icon']" class="card__icon" />
                                <h3 class="card__title">
                                    <a class="card__link" href="{{ $child['url'] }}">{{ $child['title'] }}</a>
                                </h3>
                                <p>{{ $child['card'] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    {{-- ============ Situations ============ --}}
    @if (! empty($offer['situations']))
        <section class="section" aria-labelledby="situations">
            <div class="container container--narrow">
                <h2 id="situations">{{ __('offers.common.situations_title') }}</h2>

                <ul class="check-list check-list--arrow" role="list">
                    @foreach ($offer['situations'] as $situation)
                        <li>{{ $situation }}</li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    {{-- ============ Ce que je fais ============ --}}
    @if (! empty($offer['includes']))
        <section class="section section--surface" aria-labelledby="prestation">
            <div class="container container--narrow">
                <h2 id="prestation">{{ __('offers.common.includes_title') }}</h2>

                <ul class="check-list check-list--yes" role="list">
                    @foreach ($offer['includes'] as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>

                @if (! empty($offer['links']))
                    <p class="btn-group" style="margin-top: 1.5rem">
                        @foreach ($offer['links'] as $link)
                            <a class="btn btn--outline" href="{{ route($link['route']) }}">{{ $link['label'] }}</a>
                        @endforeach
                    </p>
                @endif
            </div>
        </section>
    @endif

    {{-- ============ Tarifs ============ --}}
    @if (! empty($offer['prices']))
        <section class="section" aria-labelledby="tarifs">
            <div class="container container--narrow">
                <h2 id="tarifs">{{ __('offers.common.prices_title') }}</h2>

                <dl class="offer-prices">
                    @foreach ($offer['prices'] as $price)
                        <div class="offer-prices__row">
                            <dt>
                                {{ $price['label'] }}
                                @if (! empty($price['note']))
                                    <span class="offer-prices__note">{{ $price['note'] }}</span>
                                @endif
                            </dt>
                            <dd class="offer-prices__amount">{{ $price['amount'] }}</dd>
                        </div>
                    @endforeach
                </dl>

                <p class="text-small text-muted">{{ __('offers.common.prices_note') }}</p>
            </div>
        </section>
    @endif

    {{-- ============ Méthode ============ --}}
    @if ($offer['show_method'] ?? true)
        <section class="section section--primary" aria-labelledby="methode">
            <div class="container">
                <div class="section__header section__header--center">
                    <h2 id="methode">{{ __('offers.common.method_title') }}</h2>
                </div>

                <ol class="steps steps--four">
                    @foreach (__('offers.common.method') as $step)
                        <li class="steps__item">
                            <h3 class="steps__title">{{ $step['title'] }}</h3>
                            <p>{{ $step['text'] }}</p>
                        </li>
                    @endforeach
                </ol>

                <p class="section__footer">{{ __('offers.common.audit_deduction') }}</p>
            </div>
        </section>
    @endif

    {{-- ============ Questions ============ --}}
    @if (! empty($offer['faq']))
        <section class="section" aria-labelledby="questions">
            <div class="container container--narrow">
                <h2 id="questions">{{ __('offers.common.faq_title') }}</h2>

                <div class="faq">
                    @foreach ($offer['faq'] as $item)
                        <details class="faq__item">
                            <summary class="faq__question">{{ $item['q'] }}</summary>
                            <div class="faq__answer"><p>{{ $item['a'] }}</p></div>
                        </details>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ============ Devis ============ --}}
    <section class="section section--secondary" aria-labelledby="devis">
        <div class="container container--narrow">
            <h2 id="devis">{{ __('offers.common.cta_title') }}</h2>
            <p>{{ __('offers.common.cta_text') }}</p>

            <p class="btn-group">
                <a class="btn btn--accent btn--lg" href="{{ $quoteUrl }}">{{ __('offers.common.cta_quote') }}</a>
            </p>

            <x-phone-cta :text="__('site.quote.phone_text')" :subject="$offer['title']" />
        </div>
    </section>
@endsection
