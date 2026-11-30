<?php

declare(strict_types=1);

namespace App\Http\Requests\Site;

use App\Enums\PartnerType;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\Rule;

/**
 * Demande de devis : électricien, entreprise, gîte, exploitation, mairie.
 *
 * Enregistrée dans la même table que les anciennes demandes de partenariat,
 * dont elle reprend la forme : une structure, un contact, des besoins.
 */
class StoreQuoteRequest extends PublicFormRequest
{
    /**
     * @return array<string, string>
     */
    public static function needOptions(): array
    {
        return __('site.quote.needs');
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            ...$this->antiSpamRules(),

            'organisation_type' => ['required', Rule::in(array_keys(PartnerType::quoteOptions()))],
            'organisation_name' => ['nullable', 'string', 'max:200'],
            'contact_name' => ['required', 'string', 'max:150'],
            'phone' => $this->phoneRules(required: false),
            'email' => $this->emailRules(required: false),

            'municipality_id' => ['nullable', 'integer', Rule::exists('municipalities', 'id')->whereNull('deleted_at')],
            'municipality_name' => ['nullable', 'string', 'max:150'],

            'needs' => ['required', 'array', 'min:1'],
            'needs.*' => ['string', Rule::in(array_keys(self::needOptions()))],

            'message' => ['nullable', 'string', 'max:3000'],
            'desired_period' => ['nullable', 'string', 'max:150'],

            'consent' => ['accepted'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $this->withAntiSpam($validator);

        // Un artisan sur un chantier répond au téléphone, une mairie par
        // courriel : l'un ou l'autre suffit, mais il en faut un.
        $validator->after(function (Validator $validator): void {
            if (blank($this->input('phone')) && blank($this->input('email'))) {
                $validator->errors()->add('phone', __('validation_custom.contact_channel_required'));
            }
        });
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            ...__('validation_custom.attributes'),
            'organisation_type' => 'votre profil',
            'needs' => 'votre besoin',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function quoteData(): array
    {
        $data = $this->safe()->except([
            'consent',
            self::HONEYPOT_FIELD,
            self::TIMESTAMP_FIELD,
        ]);

        // Un propriétaire n'a pas de « structure » : son nom en tient lieu.
        $data['organisation_name'] = filled($data['organisation_name'] ?? null)
            ? $data['organisation_name']
            : $data['contact_name'];

        $data['quote_requested'] = true;

        return $data;
    }
}
