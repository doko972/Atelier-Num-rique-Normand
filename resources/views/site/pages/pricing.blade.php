@extends('layouts.site')

@section('title', __('site.pricing.title'))
@section('meta_description', __('site.pricing.meta_description'))

@section('breadcrumb')
    <x-breadcrumb :items="[__('site.pricing.title') => null]" />
@endsection

@section('content')
    <div class="page-header">
        <div class="container">
            <h1>{{ __('site.pricing.title') }}</h1>
            <p>{{ __('site.pricing.intro') }}</p>

            <p class="offer__actions">
                <a class="btn btn--accent btn--lg" href="{{ route('estimate') }}">{{ __('site.estimate.title') }}</a>
            </p>
        </div>
    </div>

    <section class="section">
        <div class="container">
            @if ($pricings->isEmpty())
                <x-alert variant="info">
                    <p>{{ __('site.pricing.empty') }}</p>
                </x-alert>
            @else
                <ul class="grid--wide grid" role="list">
                    @foreach ($pricings as $pricing)
                        <li class="price-card {{ $pricing->is_highlighted ? 'price-card--highlight' : '' }}">
                            <h2 class="card__title">{{ $pricing->label }}</h2>

                            <p class="price-card__amount">
                                {{ $pricing->formattedAmount() }}
                                @if ($pricing->unit)
                                    <span class="price-card__unit">{{ $pricing->unit }}</span>
                                @endif
                            </p>

                            @if ($pricing->description)
                                <p>{{ $pricing->description }}</p>
                            @endif

                            @if (filled($pricing->includes))
                                <h3 class="text-small" style="margin-top: 1rem">{{ __('site.pricing.includes') }}</h3>
                                <ul class="price-card__includes" role="list">
                                    @foreach ($pricing->includes as $item)
                                        <li>{{ $item }}</li>
                                    @endforeach
                                </ul>
                            @endif

                            @if ($pricing->travel_costs || $pricing->payment_methods || $pricing->cancellation_policy)
                                <dl class="text-small text-muted" style="margin-top: 1rem">
                                    @if ($pricing->travel_costs)
                                        <dt><strong>{{ __('site.pricing.travel') }}</strong></dt>
                                        <dd>{{ $pricing->travel_costs }}</dd>
                                    @endif

                                    @if ($pricing->payment_methods)
                                        <dt><strong>{{ __('site.pricing.payment') }}</strong></dt>
                                        <dd>{{ $pricing->payment_methods }}</dd>
                                    @endif

                                    @if ($pricing->cancellation_policy)
                                        <dt><strong>{{ __('site.pricing.cancellation') }}</strong></dt>
                                        <dd>{{ $pricing->cancellation_policy }}</dd>
                                    @endif
                                </dl>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </section>

    <section class="section section--surface" aria-labelledby="bon-a-savoir">
        <div class="container container--narrow">
            <h2 id="bon-a-savoir">{{ __('site.pricing.notes_title') }}</h2>

            <ul class="check-list check-list--yes" role="list">
                @foreach (__('site.pricing.notes') as $note)
                    <li>{{ $note }}</li>
                @endforeach
            </ul>

            <p class="btn-group" style="margin-top: 1.5rem">
                <a class="btn btn--accent btn--lg" href="{{ route('quote.create') }}">{{ __('site.pricing.quote_cta') }}</a>
            </p>
        </div>
    </section>

    <section class="section section--secondary">
        <div class="container container--narrow">
            <x-phone-cta :text="__('site.quote.phone_text')" />
        </div>
    </section>
@endsection
