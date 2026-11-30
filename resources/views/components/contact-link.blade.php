{{--
    Lien d'appel, de SMS ou de WhatsApp sans le numéro en clair.

    Le numéro n'est écrit nulle part dans la page : il est masqué dans un
    attribut, et le script (resources/js/modules/contact-links.js) le
    reconstitue au moment du clic. Les robots qui collectent les numéros en
    lisant le code des pages repartent bredouilles.

    Sans JavaScript, le lien mène au formulaire de contact : personne ne
    reste sans moyen de joindre le service.

    @props string      $channel  `tel`, `sms` ou `whatsapp`
    @props string|null $body     début de message prérempli (SMS, WhatsApp)
--}}
@props(['channel' => 'tel', 'body' => null])

@php $settings = app(\App\Services\SettingsService::class); @endphp

<a
    href="{{ route('contact.create') }}"
    data-contact="{{ $channel }}"
    data-contact-key="{{ $settings->contactKey($channel) }}"
    @if ($body) data-contact-body="{{ $body }}" @endif
    @if ($channel === 'whatsapp') data-contact-new-window @endif
    {{ $attributes }}
>{{ $slot }}</a>
