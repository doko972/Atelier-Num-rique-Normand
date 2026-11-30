<?php

declare(strict_types=1);

namespace App\Enums;

use App\Enums\Concerns\HasLabel;

/**
 * Nature d'une prestation réalisée et facturée.
 *
 * Calquée sur l'offre du site (novembre 2026) : elle sert à voir quelles
 * prestations font réellement le chiffre d'affaires. Les anciennes natures
 * « services à la personne » ont été ramenées à « autre » par migration.
 */
enum InterventionActivity: string
{
    use HasLabel;

    case Audit = 'audit';
    case Wifi = 'wifi';
    case Link = 'link';
    case Starlink = 'starlink';
    case Rack = 'rack';
    case Cameras = 'cameras';
    case Electrician = 'electrician';
    case Workshop = 'workshop';
    case Other = 'other';

    public function badgeVariant(): string
    {
        return match ($this) {
            self::Audit => 'info',
            self::Electrician => 'primary',
            self::Workshop => 'success',
            default => 'neutral',
        };
    }
}
