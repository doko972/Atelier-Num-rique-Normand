<?php

declare(strict_types=1);

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

/**
 * Pages d'offre : WiFi et réseau, électriciens, collectivités.
 *
 * Le contenu vit dans lang/fr/offers.php : une page par situation, chacune
 * déclarée par sa clé. La route porte la clé (`->defaults('page', …)`), ce
 * qui garde des adresses explicites dans routes/web.php.
 */
class OfferController extends Controller
{
    /**
     * Clé de page => nom de route.
     *
     * @var array<string, string>
     */
    public const array ROUTES = [
        'wifi' => 'offers.wifi',
        'wifi_stone' => 'offers.wifi.stone',
        'wifi_link' => 'offers.wifi.link',
        'wifi_outdoor' => 'offers.wifi.outdoor',
        'wifi_starlink' => 'offers.wifi.starlink',
        'wifi_business' => 'offers.wifi.business',
        'wifi_farm' => 'offers.wifi.farm',
        'electricians' => 'offers.electricians',
        'collectivites' => 'offers.collectivites',
        'collectivites_workshops' => 'offers.collectivites.workshops',
        'collectivites_network' => 'offers.collectivites.network',
    ];

    /**
     * Pictogramme de chaque page, repris sur les cartes qui y mènent.
     *
     * @var array<string, string>
     */
    public const array ICONS = [
        'wifi' => 'wifi',
        'wifi_stone' => 'maison',
        'wifi_link' => 'wifi',
        'wifi_outdoor' => 'exterieur',
        'wifi_starlink' => 'antenne',
        'wifi_business' => 'baie',
        'wifi_farm' => 'tracteur',
        'electricians' => 'prise',
        'collectivites' => 'administration',
        'collectivites_workshops' => 'personnes',
        'collectivites_network' => 'administration',
    ];

    /**
     * Profil coché d'office dans la demande de devis ouverte depuis la page.
     *
     * @var array<string, string>
     */
    public const array PROFILES = [
        'wifi_stone' => 'gite',
        'wifi_business' => 'company',
        'wifi_farm' => 'farm',
        'electricians' => 'electrician',
        'collectivites' => 'city_hall',
        'collectivites_workshops' => 'city_hall',
        'collectivites_network' => 'city_hall',
    ];

    /**
     * Situation du simulateur de devis correspondant à la page, s'il y en a.
     *
     * @var array<string, string>
     */
    public const array ESTIMATES = [
        'wifi' => 'wifi',
        'wifi_stone' => 'wifi',
        'wifi_outdoor' => 'wifi',
        'wifi_link' => 'link',
        'wifi_starlink' => 'starlink',
    ];

    public function __invoke(string $page): View
    {
        abort_unless(array_key_exists($page, self::ROUTES), 404);

        $offer = __("offers.pages.{$page}");

        return view('site.offers.show', [
            'key' => $page,
            'offer' => $offer,
            'quoteUrl' => route('quote.create', array_filter(['profil' => self::PROFILES[$page] ?? null])),
            'estimateUrl' => isset(self::ESTIMATES[$page]) ? route('estimate', ['situation' => self::ESTIMATES[$page]]) : null,
            'parent' => isset($offer['parent'])
                ? ['title' => __("offers.pages.{$offer['parent']}.title"), 'url' => route(self::ROUTES[$offer['parent']])]
                : null,
            'children' => collect($offer['children'] ?? [])
                ->map(fn (string $child): array => [
                    'title' => self::cardTitle($child),
                    'card' => __("offers.pages.{$child}.card"),
                    'url' => route(self::ROUTES[$child]),
                    'icon' => self::ICONS[$child],
                ])
                ->all(),
        ]);
    }

    /**
     * Titre court d'une page sur sa carte, ou son titre complet à défaut.
     */
    public static function cardTitle(string $page): string
    {
        $short = __("offers.pages.{$page}.card_title");

        return $short === "offers.pages.{$page}.card_title"
            ? __("offers.pages.{$page}.title")
            : $short;
    }

    /**
     * Adresse d'une page d'offre, pour le plan du site et les liens.
     */
    public static function url(string $page): string
    {
        return route(self::ROUTES[$page]);
    }
}
