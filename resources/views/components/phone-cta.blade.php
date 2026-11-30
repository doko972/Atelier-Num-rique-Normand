{{--
    Bloc « appelez-moi ou écrivez-moi ».

    Proposé à côté de chaque formulaire. L'écrit y a autant de place que
    l'appel : un message accompagné de photos dit souvent plus, et se lit
    entre deux chantiers, quand un appel serait manqué.

    @props string|null $text     phrase d'accroche propre à la page
    @props string|null $subject  sujet repris dans le message prérempli
--}}
@props(['variant' => 'default', 'text' => null, 'subject' => null])

@php $settings = app(\App\Services\SettingsService::class); @endphp

@if ($settings->hasPhone())
    <div {{ $attributes->merge(['class' => 'form__phone-fallback']) }}>
        <h2 class="h4">{{ __('site.common.phone_fallback_title') }}</h2>

        <p>{{ $text ?? __('site.common.phone_fallback_text') }}</p>

        <p>
            <x-contact-link channel="tel" class="btn btn--secondary btn--lg">
                <x-icon name="telephone" class="btn__icon" />
                {{ __('site.call.me') }}
            </x-contact-link>
        </p>

        <h3 class="h5" style="margin-top: 1.5rem">{{ __('site.message.title') }}</h3>
        <p class="text-small">{{ __('site.message.intro') }}</p>

        <x-message-buttons :subject="$subject" />

        @if ($settings->openingHours()->isNotEmpty())
            <p class="text-small text-muted" style="margin-top: 1rem">
                @if ($settings->isOpenAt())
                    {{ __('site.call.open') }}
                @else
                    {{ __('site.call.closed') }}
                    {{ $settings->string('closed_message') }}
                @endif
            </p>
        @endif
    </div>
@endif
