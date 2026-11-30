{{--
    Boutons « écrivez-moi » : WhatsApp et SMS, avec un début de message.

    Un message vaut souvent mieux qu'un appel : la personne décrit son besoin
    et joint des photos (la box, la baie, le pignon), et la réponse arrive
    entre deux chantiers au lieu d'un appel manqué.

    Le SMS est réservé aux téléphones : sur un ordinateur, un lien `sms:`
    n'ouvre rien. WhatsApp, lui, ouvre WhatsApp Web.

    @props string|null $subject  sujet repris dans le message (titre de la page)
--}}
@props(['subject' => null])

@php
    $settings = app(\App\Services\SettingsService::class);

    $text = $subject
        ? __('site.message.prefill_subject', ['subject' => $subject])
        : __('site.message.prefill');
@endphp

@if ($settings->hasPhone() || $settings->hasWhatsapp())
    <div {{ $attributes->merge(['class' => 'message-buttons']) }}>
        @if ($settings->hasWhatsapp())
            <x-contact-link channel="whatsapp" :body="$text" class="btn btn--whatsapp">
                <x-icon name="whatsapp" class="btn__icon" />
                {{ __('site.message.whatsapp') }}
                <span class="visually-hidden">({{ __('site.common.new_window') }})</span>
            </x-contact-link>
        @endif

        @if ($settings->hasPhone())
            <x-contact-link channel="sms" :body="$text" class="btn btn--sms">
                <x-icon name="discussion" class="btn__icon" />
                {{ __('site.message.sms') }}
            </x-contact-link>
        @endif
    </div>
@endif
