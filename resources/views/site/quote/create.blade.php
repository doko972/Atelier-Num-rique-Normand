@extends('layouts.site')

@section('title', __('site.quote.title'))
@section('meta_description', __('site.quote.meta_description'))

@section('breadcrumb')
    <x-breadcrumb :items="[__('site.quote.title') => null]" />
@endsection

@section('content')
    <div class="page-header">
        <div class="container container--narrow">
            <h1>{{ __('site.quote.title') }}</h1>
            <p>{{ __('site.quote.intro') }}</p>
        </div>
    </div>

    <section class="section">
        <div class="container container--narrow">
            {{-- Le formulaire est long sur un téléphone : un message avec
                 quelques photos en dit souvent autant, en moins de temps. --}}
            @if (app(\App\Services\SettingsService::class)->hasPhone())
                <div class="callout" style="margin-bottom: 2rem">
                    <h2 class="callout__title">{{ __('site.quote.shortcut_title') }}</h2>
                    <p>{{ __('site.message.intro') }}</p>
                    <x-message-buttons />
                </div>
            @endif

            <x-form-errors />

            <p class="form__required-note">{{ __('site.common.required_fields') }}</p>

            <form method="POST" action="{{ route('quote.store') }}" class="form" data-guard-submit>
                @csrf
                <x-honeypot />

                <fieldset class="fieldset">
                    <legend class="fieldset__legend">{{ __('site.quote.you') }}</legend>

                    <x-radio-group
                        name="organisation_type"
                        :legend="__('site.quote.fields.profile')"
                        :options="$profiles"
                        :value="$selectedProfile"
                        required
                    />

                    <x-field
                        name="organisation_name"
                        :label="__('site.quote.fields.organisation_name')"
                        :help="__('site.quote.fields.organisation_name_help')"
                        autocomplete="organization"
                    />

                    <x-field name="contact_name" :label="__('site.quote.fields.contact_name')" required autocomplete="name" />

                    <x-field
                        name="phone"
                        type="tel"
                        :label="__('site.quote.fields.phone')"
                        :help="__('site.quote.fields.channel_help')"
                        autocomplete="tel"
                        placeholder="06 00 00 00 00"
                    />

                    <x-field name="email" type="email" :label="__('site.quote.fields.email')" autocomplete="email" />
                </fieldset>

                <fieldset class="fieldset">
                    <legend class="fieldset__legend">{{ __('site.quote.project') }}</legend>

                    <div class="field">
                        <fieldset>
                            <legend class="field__label">
                                {{ __('site.quote.fields.needs') }}
                                <span class="required-mark" aria-hidden="true">*</span>
                            </legend>

                            <span class="field__hint">{{ __('site.quote.fields.needs_help') }}</span>

                            <div class="choice-list">
                                @foreach ($needs as $value => $label)
                                    <x-checkbox
                                        name="needs[]"
                                        :value="$value"
                                        :label="$label"
                                        :checked="in_array($value, (array) old('needs', $prefillNeeds), true)"
                                    />
                                @endforeach
                            </div>

                            @error('needs')
                                <p class="field__error">{{ $message }}</p>
                            @enderror
                        </fieldset>
                    </div>

                    <x-field
                        name="municipality_id"
                        type="select"
                        :label="__('site.quote.fields.municipality')"
                        :options="$municipalities->pluck('name', 'id')->all()"
                        :empty-option="__('site.quote.fields.municipality_empty')"
                    />

                    <x-field
                        name="municipality_name"
                        :label="__('site.quote.fields.municipality_other')"
                        :help="__('site.quote.fields.municipality_other_help')"
                    />

                    <x-field
                        name="message"
                        type="textarea"
                        :value="$prefillMessage"
                        :label="__('site.quote.fields.message')"
                        :help="__('site.quote.fields.message_help')"
                        :rows="6"
                        maxlength="3000"
                    />

                    <x-field
                        name="desired_period"
                        :label="__('site.quote.fields.period')"
                        :help="__('site.quote.fields.period_help')"
                    />
                </fieldset>

                <fieldset class="fieldset">
                    <legend class="fieldset__legend">{{ __('site.quote.data') }}</legend>

                    <x-checkbox
                        name="consent"
                        :label="__('consent.labels.partnership_request')"
                        :description="__('consent.statements.partnership_request')"
                        required
                    />
                </fieldset>

                <div class="form__actions">
                    <button type="submit" class="btn btn--accent btn--lg" data-submitting-label="{{ __('site.common.sending') }}">
                        {{ __('site.quote.submit') }}
                    </button>
                </div>
            </form>

            <x-phone-cta :text="__('site.quote.phone_text')" />
        </div>
    </section>
@endsection
