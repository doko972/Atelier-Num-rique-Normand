<?php

declare(strict_types=1);

namespace App\Enums;

use App\Enums\Concerns\HasLabel;

/**
 * Nature d'une structure partenaire ou demandeuse (codex §15).
 */
enum PartnerType: string
{
    use HasLabel;

    case CityHall = 'city_hall';
    case SocialCentre = 'social_centre';
    case Ccas = 'ccas';
    case Library = 'library';
    case Association = 'association';
    case SeniorResidence = 'senior_residence';
    case Ehpad = 'ehpad';
    case NeighbourhoodHouse = 'neighbourhood_house';
    case FranceServices = 'france_services';
    case Company = 'company';
    case TrainingOrganisation = 'training_organisation';
    // Profils de la demande de devis.
    case Electrician = 'electrician';
    case ItProvider = 'it_provider';
    case Gite = 'gite';
    case Farm = 'farm';
    case Homeowner = 'homeowner';
    case Other = 'other';

    /**
     * Profils proposés dans la demande de devis, dans l'ordre d'affichage.
     *
     * @return array<string, string>
     */
    public static function quoteOptions(): array
    {
        $options = [];

        foreach ([
            self::Electrician, self::ItProvider, self::Company, self::Farm,
            self::Gite, self::Homeowner, self::CityHall, self::Association, self::Other,
        ] as $case) {
            $options[$case->value] = __("site.quote.profiles.{$case->value}");
        }

        return $options;
    }
}
