<?php

declare(strict_types=1);

namespace App\Services;

use App\Enums\MaterialCategory;
use App\Models\Material;
use App\Models\Pricing;
use App\Support\Estimate;

/**
 * Simulateur de devis : applique les règles de terrain aux réponses du
 * client.
 *
 * Les règles vivent dans config/site.php (`estimator`) ; le matériel et son
 * prix public dans le catalogue du back-office ; le taux horaire et le
 * forfait Starlink dans la grille de tarifs. Rien n'est écrit ici en dur,
 * pour qu'un réglage ne demande jamais de toucher au code.
 */
class Estimator
{
    /** Taux horaire de repli si la grille n'en publie pas. */
    private const int FALLBACK_HOURLY_CENTS = 5500;

    /** @var array<string, Material|null> */
    private array $materialCache = [];

    // -------------------------------------------------------------------------
    // WiFi maison ou gîte
    // -------------------------------------------------------------------------

    /**
     * Deux scénarios côte à côte : câblé, et sans travaux.
     *
     * @param  array{surface: int, floors: int, thick_walls: bool, outdoor: bool, access: string, client_drilling: bool, existing_lines: bool}  $input
     * @return array{wired: Estimate, wireless: Estimate, access_points: int}
     */
    public function wifi(array $input): array
    {
        $m2 = $input['thick_walls']
            ? (int) config('site.estimator.wifi_m2_per_access_point_thick_walls')
            : (int) config('site.estimator.wifi_m2_per_access_point');

        // Une borne pour 50 m² (35 derrière des murs épais), et au moins une
        // par étage : un plancher arrête le signal autant qu'un mur.
        $indoor = max((int) ceil($input['surface'] / max(1, $m2)), $input['floors'], 1);
        $outdoor = $input['outdoor'] ? 1 : 0;

        $needs = ['wifi_audit', 'wifi_mesh', 'guest_network', ...($outdoor ? ['wifi_outdoor'] : [])];
        $subtitle = __('site.estimate.wifi.subtitle', ['surface' => $input['surface'], 'floors' => $input['floors']]);

        return [
            'wired' => $this->wifiWired($indoor, $outdoor, $input, $subtitle, $needs),
            'wireless' => $this->wifiWireless($indoor, $outdoor, $input, $subtitle, $needs),
            'access_points' => $indoor + $outdoor,
        ];
    }

    /**
     * @param  array<string, mixed>  $input
     * @param  array<int, string>  $needs
     */
    private function wifiWired(int $indoor, int $outdoor, array $input, string $subtitle, array $needs): Estimate
    {
        $total = $indoor + $outdoor;
        $estimate = new Estimate(__('site.estimate.wifi.wired_title'), $subtitle, $needs);

        $estimate
            ->addMaterial(MaterialCategory::IndoorAccessPoint, $indoor, $this->material(MaterialCategory::IndoorAccessPoint))
            ->addMaterial(MaterialCategory::OutdoorAccessPoint, $outdoor, $this->material(MaterialCategory::OutdoorAccessPoint));

        // Plusieurs bornes : un switch qui les alimente par le câble. Une
        // seule : un injecteur suffit.
        $total >= 2
            ? $estimate->addMaterial(MaterialCategory::Switch, 1, $this->material(MaterialCategory::Switch))
            : $estimate->addMaterial(MaterialCategory::PoeInjector, 1, $this->material(MaterialCategory::PoeInjector));

        $estimate->addMaterial(MaterialCategory::Cable, 1, $this->material(MaterialCategory::Cable));

        $estimate
            ->addLabour(
                trans_choice('site.estimate.labour.access_points', $total, ['count' => $total]),
                $this->hours('access_point_minutes', $total),
                $this->hours('access_point_minutes', $total),
                $this->hourlyCents(),
            )
            ->addLabour(
                __('site.estimate.labour.network_setup'),
                $this->hours('network_setup_minutes'),
                $this->hours('network_setup_minutes'),
                $this->hourlyCents(),
            );

        // La borne posée près de la box n'a pas besoin de câble neuf.
        $points = max(0, $total - 1);
        $access = $this->effectiveAccess($input['access'], $input['client_drilling']);

        if ($points === 0) {
            // Rien à tirer.
        } elseif ($access === 'hard') {
            $estimate->addUnpriced(
                trans_choice('site.estimate.labour.cabling', $points, ['count' => $points]),
                __('site.estimate.notes.cabling_hard'),
            );
        } else {
            [$min, $max] = config("site.estimator.cabling_hours.{$access}");

            $estimate->addLabour(
                trans_choice('site.estimate.labour.cabling', $points, ['count' => $points]),
                $min * $points,
                $max * $points,
                $this->hourlyCents(),
            );
        }

        if ($input['client_drilling']) {
            $estimate->addNote(__('site.estimate.notes.client_drilling'));
        }

        return $estimate->addNote(__('site.estimate.notes.cabling_time'));
    }

    /**
     * @param  array<string, mixed>  $input
     * @param  array<int, string>  $needs
     */
    private function wifiWireless(int $indoor, int $outdoor, array $input, string $subtitle, array $needs): Estimate
    {
        $estimate = new Estimate(__('site.estimate.wifi.wireless_title'), $subtitle, $needs);

        $estimate->addMaterial(MaterialCategory::MeshKit, $indoor, $this->material(MaterialCategory::MeshKit));

        // Lignes de téléphone ou câbles d'antenne existants : des
        // adaptateurs relient les modules par la ligne, bien mieux que par
        // la radio derrière un mur épais.
        $adapters = $input['existing_lines'] ? max(0, $indoor - 1) : 0;
        $estimate->addMaterial(MaterialCategory::LineAdapter, $adapters, $this->material(MaterialCategory::LineAdapter));

        $estimate
            ->addLabour(
                trans_choice('site.estimate.labour.mesh_nodes', $indoor, ['count' => $indoor]),
                $this->hours('mesh_node_minutes', $indoor),
                $this->hours('mesh_node_minutes', $indoor),
                $this->hourlyCents(),
            )
            ->addLabour(
                __('site.estimate.labour.network_setup'),
                $this->hours('network_setup_minutes'),
                $this->hours('network_setup_minutes'),
                $this->hourlyCents(),
            );

        if ($adapters > 0) {
            $estimate->addLabour(
                trans_choice('site.estimate.labour.line_adapters', $adapters, ['count' => $adapters]),
                $this->hours('line_adapter_minutes', $adapters),
                $this->hours('line_adapter_minutes', $adapters),
                $this->hourlyCents(),
            );
        }

        $estimate->addNote(__($input['thick_walls'] ? 'site.estimate.notes.wireless_thick' : 'site.estimate.notes.wireless'));

        if ($outdoor) {
            $estimate->addNote(__('site.estimate.notes.wireless_outdoor'));
        }

        return $estimate;
    }

    /**
     * Le client qui perce lui-même les passages fait gagner un cran : un
     * accès difficile devient moyen, un accès moyen devient facile.
     */
    private function effectiveAccess(string $access, bool $clientDrilling): string
    {
        if (! $clientDrilling) {
            return $access;
        }

        return match ($access) {
            'hard' => 'medium',
            default => 'easy',
        };
    }

    // -------------------------------------------------------------------------
    // Liaison entre bâtiments
    // -------------------------------------------------------------------------

    /**
     * @param  array{distance: string, visibility: string, remote_wifi: bool}  $input
     */
    public function link(array $input): Estimate
    {
        $estimate = new Estimate(
            __('site.estimate.link.title'),
            __("site.estimate.link.distances.{$input['distance']}"),
            ['building_link', ...($input['remote_wifi'] ? ['wifi_mesh'] : [])],
        );

        if ($input['visibility'] === 'no') {
            return $estimate
                ->addUnpriced(__('site.estimate.labour.link'), __('site.estimate.notes.link_no_visibility'));
        }

        $estimate->addMaterial(MaterialCategory::RadioBridge, 1, $this->material(MaterialCategory::RadioBridge));

        [$min, $max] = config('site.estimator.radio_bridge_hours');
        $estimate->addLabour(__('site.estimate.labour.radio_bridge'), $min, $max, $this->hourlyCents());

        if ($input['remote_wifi']) {
            $estimate
                ->addMaterial(MaterialCategory::IndoorAccessPoint, 1, $this->material(MaterialCategory::IndoorAccessPoint))
                ->addLabour(
                    trans_choice('site.estimate.labour.access_points', 1, ['count' => 1]),
                    $this->hours('access_point_minutes'),
                    $this->hours('access_point_minutes'),
                    $this->hourlyCents(),
                );
        }

        if ($input['visibility'] === 'unknown') {
            $estimate->addNote(__('site.estimate.notes.link_unknown_visibility'));
        }

        if ($input['distance'] === 'long') {
            $estimate->addNote(__('site.estimate.notes.link_long'));
        }

        return $estimate;
    }

    // -------------------------------------------------------------------------
    // Starlink
    // -------------------------------------------------------------------------

    /**
     * @param  array{mount: string, has_kit: bool, failover: bool}  $input
     */
    public function starlink(array $input): Estimate
    {
        $estimate = new Estimate(
            __('site.estimate.starlink.title'),
            __("site.estimate.starlink.mounts.{$input['mount']}"),
            ['starlink', ...($input['failover'] ? ['failover'] : [])],
        );

        if (! $input['has_kit']) {
            $estimate->addMaterial(MaterialCategory::Starlink, 1, $this->material(MaterialCategory::Starlink));
        }

        $estimate->addMaterial(MaterialCategory::StarlinkMount, 1, $this->material(MaterialCategory::StarlinkMount));

        $estimate->addFlat(__('site.estimate.labour.starlink'), $this->pricingCents('installation-starlink', 18000));

        [$min, $max] = config("site.estimator.starlink_extra_hours.{$input['mount']}");

        if ($max > 0) {
            $estimate->addLabour(__('site.estimate.labour.starlink_extra'), $min, $max, $this->hourlyCents());
        }

        if ($input['failover']) {
            [$min, $max] = config('site.estimator.failover_hours');

            $estimate
                ->addMaterial(MaterialCategory::Failover, 1, $this->material(MaterialCategory::Failover))
                ->addLabour(__('site.estimate.labour.failover'), $min, $max, $this->hourlyCents());
        }

        if (in_array($input['mount'], ['roof', 'mast'], true)) {
            $estimate->addNote(__('site.estimate.notes.lift'));
        }

        return $estimate;
    }

    // -------------------------------------------------------------------------
    // Outils
    // -------------------------------------------------------------------------

    /**
     * Matériel conseillé d'une famille : le premier actif, dans l'ordre du
     * catalogue.
     */
    private function material(MaterialCategory $category): ?Material
    {
        return $this->materialCache[$category->value] ??= Material::query()
            ->active()
            ->where('category', $category)
            ->orderBy('position')
            ->orderBy('id')
            ->first();
    }

    private function hourlyCents(): int
    {
        return $this->pricingCents('taux-horaire', self::FALLBACK_HOURLY_CENTS);
    }

    private function pricingCents(string $slug, int $fallback): int
    {
        return (int) (Pricing::query()->published()->where('slug', $slug)->value('amount_cents') ?? $fallback);
    }

    private function hours(string $key, int $times = 1): float
    {
        return (int) config("site.estimator.{$key}") * $times / 60;
    }
}
