<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\OpeningHour;
use App\Models\SiteSetting;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

/**
 * Accès aux paramètres administrables du site.
 *
 * L'ensemble est mis en cache : afficher le numéro de téléphone dans l'en-tête
 * de chaque page ne doit pas coûter une requête supplémentaire.
 */
class SettingsService
{
    /** @var Collection<string, mixed>|null */
    protected ?Collection $cache = null;

    /**
     * Valeurs de repli utilisées tant que le paramètre n'a pas été renseigné.
     *
     * @var array<string, mixed>
     */
    protected const array DEFAULTS = [
        'site_name' => 'L’Atelier Numérique Normand',
        'site_tagline' => 'Réseau, WiFi et connexion en Suisse Normande',
        'adviser_name' => '',
        'phone' => '',
        'phone_display' => '',
        'email' => '',
        'address' => '',
        'postal_code' => '',
        'city' => '',
        'closed_message' => 'Vous pouvez laisser un message avec votre nom et votre numéro. Je vous rappellerai dès que possible.',
        'home_hero_title' => 'Le WiFi qui passe les murs en pierre, et le réseau qui relie vos bâtiments.',
        'home_hero_subtitle' => 'Gîtes, entreprises, exploitations agricoles et mairies : audit, installation et configuration, de la baie de brassage au pont WiFi.',
        'home_final_cta' => 'Décrivez votre projet en quelques lignes, ou appelez-moi : je vous rappelle pour fixer l’audit.',
        'meta_description' => 'WiFi pour maisons en pierre et gîtes, ponts radio entre bâtiments, Starlink, baies de brassage et configuration réseau pour électriciens, autour de Condé-en-Normandie.',
        'home_visit_area' => '',
        'siret' => '',
        'legal_status' => '',
        'publication_director' => '',
        'hosting_provider' => '',
        'social_facebook' => '',
        'whatsapp_number' => '',
    ];

    /**
     * Valeur d'un paramètre, avec repli.
     */
    public function get(string $key, mixed $default = null): mixed
    {
        $value = $this->all()->get($key);

        if (blank($value)) {
            return $default ?? self::DEFAULTS[$key] ?? null;
        }

        return $value;
    }

    public function string(string $key, string $default = ''): string
    {
        return (string) ($this->get($key) ?? $default);
    }

    public function bool(string $key, bool $default = false): bool
    {
        $value = $this->get($key);

        return $value === null ? $default : filter_var($value, FILTER_VALIDATE_BOOL);
    }

    /**
     * Tous les paramètres, typés et mis en cache.
     *
     * @return Collection<string, mixed>
     */
    public function all(): Collection
    {
        if ($this->cache !== null) {
            return $this->cache;
        }

        $values = Cache::rememberForever(
            SiteSetting::CACHE_KEY,
            fn (): array => SiteSetting::query()
                ->get()
                ->mapWithKeys(fn (SiteSetting $setting): array => [
                    $setting->key => $setting->typedValue(),
                ])
                ->all(),
        );

        return $this->cache = collect($values);
    }

    /**
     * Numéro de téléphone au format `tel:` (sans espace ni séparateur).
     */
    public function phoneLink(): string
    {
        return 'tel:'.$this->normalizedPhone();
    }

    /**
     * Même numéro, en lien d'envoi de SMS.
     *
     * Le SMS n'est pas un canal secondaire par confort : pour une personne
     * malentendante — la presbyacousie touche une large part des plus de
     * 65 ans —, c'est le téléphone qui est le canal difficile, pas l'écrit.
     */
    public function smsLink(?string $body = null): string
    {
        // `?&body=` et non `?body=` : la seule forme comprise à la fois par
        // l'application Messages d'iPhone et par celles d'Android.
        return 'sms:'.$this->normalizedPhone()
            .($body === null || $body === '' ? '' : '?&body='.rawurlencode($body));
    }

    /**
     * Numéro masqué, à placer dans un attribut `data-` : le script le
     * reconstitue au clic seulement. Le numéro n'apparaît ainsi jamais en
     * clair dans la page, ni dans le texte ni dans un lien, là où les robots
     * collecteurs le cherchent.
     *
     * Ce n'est pas un chiffrement : un robot qui exécute le JavaScript et
     * clique sur les boutons le retrouverait. C'est la grande majorité des
     * collecteurs, qui ne font que lire le code de la page, qui est écartée.
     */
    public function contactKey(string $channel): string
    {
        $number = $channel === 'whatsapp' ? $this->whatsappNumber() : $this->normalizedPhone();

        return base64_encode(strrev($number));
    }

    /**
     * Le bouton WhatsApp n'apparaît que si un numéro est renseigné : il doit
     * correspondre à un compte WhatsApp réellement installé.
     */
    public function hasWhatsapp(): bool
    {
        return $this->whatsappNumber() !== '';
    }

    /**
     * Lien « cliquer pour discuter », avec un début de message prérempli.
     * Il ouvre l'application sur téléphone, et WhatsApp Web sur ordinateur.
     */
    public function whatsappLink(?string $text = null): string
    {
        return 'https://wa.me/'.$this->whatsappNumber()
            .($text === null || $text === '' ? '' : '?text='.rawurlencode($text));
    }

    /**
     * Numéro au format international sans « + » ni espace : 33612345678.
     */
    private function whatsappNumber(): string
    {
        $digits = preg_replace('/\D/', '', $this->string('whatsapp_number')) ?? '';

        return match (true) {
            $digits === '' => '',
            str_starts_with($digits, '00') => substr($digits, 2),
            str_starts_with($digits, '0') => '33'.substr($digits, 1),
            default => $digits,
        };
    }

    /**
     * Numéro réduit aux chiffres, seule forme acceptée par `tel:` et `sms:`.
     */
    private function normalizedPhone(): string
    {
        return preg_replace('/[^\d+]/', '', $this->string('phone')) ?? '';
    }

    /**
     * Numéro tel qu'il doit être lu : « 06 12 34 56 78 ».
     */
    public function phoneDisplay(): string
    {
        return $this->string('phone_display') ?: $this->string('phone');
    }

    public function hasPhone(): bool
    {
        return filled($this->string('phone'));
    }

    /**
     * Horaires d'appel, mis en cache.
     *
     * Seules les valeurs brutes sont mises en cache, jamais les modèles
     * sérialisés : un objet stocké en cache dépend de sa classe au moment de
     * la relecture, ce qui casse dès qu'un déploiement modifie le modèle.
     *
     * @return Collection<int, OpeningHour>
     */
    public function openingHours(): Collection
    {
        $rows = Cache::rememberForever(
            OpeningHour::CACHE_KEY,
            fn (): array => OpeningHour::query()->ordered()->get()->map(
                fn (OpeningHour $hour): array => $hour->getAttributes(),
            )->all(),
        );

        return OpeningHour::hydrate($rows);
    }

    /**
     * Le service est-il joignable à l'instant donné ?
     */
    public function isOpenAt(?CarbonImmutable $moment = null): bool
    {
        $moment ??= CarbonImmutable::now();

        return $this->openingHours()->contains(
            fn (OpeningHour $hour): bool => $hour->covers($moment),
        );
    }

    /**
     * Vide le cache après une modification depuis le back-office.
     */
    public function flush(): void
    {
        $this->cache = null;
        Cache::forget(SiteSetting::CACHE_KEY);
        Cache::forget(OpeningHour::CACHE_KEY);
    }
}
