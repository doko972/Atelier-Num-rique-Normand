<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\MaterialCategory;
use App\Models\Concerns\Auditable;
use App\Models\Concerns\TracksAuthor;
use App\Support\FrenchFormat;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Matériel conseillé, avec son prix public et où l'acheter.
 *
 * Un prix non revérifié depuis trois mois est signalé au tableau de bord :
 * le simulateur afficherait sinon un prix que le client ne retrouverait pas.
 */
class Material extends Model
{
    use Auditable, SoftDeletes, TracksAuthor;

    /** Au-delà, le prix est considéré comme à revérifier. */
    public const int STALE_AFTER_DAYS = 90;

    protected $fillable = [
        'name',
        'category',
        'reference',
        'price_cents',
        'unit',
        'supplier',
        'purchase_url',
        'checked_on',
        'is_active',
        'notes',
        'position',
    ];

    protected function casts(): array
    {
        return [
            'category' => MaterialCategory::class,
            'price_cents' => 'integer',
            'checked_on' => 'date',
            'is_active' => 'boolean',
            'position' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        // Saisir ou corriger un prix, c'est l'avoir constaté : la date de
        // vérification suit, sauf si elle a été renseignée à la main.
        static::saving(function (Material $material): void {
            if ($material->checked_on === null
                || ($material->isDirty('price_cents') && ! $material->isDirty('checked_on'))) {
                $material->checked_on = today();
            }
        });
    }

    public function formattedPrice(): string
    {
        return FrenchFormat::money($this->price_cents);
    }

    public function isStale(): bool
    {
        return $this->checked_on->lt(today()->subDays(self::STALE_AFTER_DAYS));
    }

    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Prix actifs qui n'ont pas été revérifiés depuis trois mois.
     *
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeStale(Builder $query): Builder
    {
        return $query->active()->whereDate('checked_on', '<', today()->subDays(self::STALE_AFTER_DAYS));
    }
}
