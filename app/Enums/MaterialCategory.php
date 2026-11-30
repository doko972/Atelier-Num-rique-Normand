<?php

declare(strict_types=1);

namespace App\Enums;

use App\Enums\Concerns\HasLabel;

/**
 * Familles de matériel du catalogue.
 *
 * Le simulateur de devis choisit le matériel par famille : « une borne
 * intérieure pour 50 m² », « un pont radio par liaison », etc.
 */
enum MaterialCategory: string
{
    use HasLabel;

    case IndoorAccessPoint = 'indoor_access_point';
    case OutdoorAccessPoint = 'outdoor_access_point';
    case MeshKit = 'mesh_kit';
    case Router = 'router';
    case Switch = 'switch';
    case PoeInjector = 'poe_injector';
    case RadioBridge = 'radio_bridge';
    case Starlink = 'starlink';
    case StarlinkMount = 'starlink_mount';
    case Failover = 'failover';
    case LineAdapter = 'line_adapter';
    case Cable = 'cable';
    case NetworkOutlet = 'network_outlet';
    case Rack = 'rack';
    case PatchPanel = 'patch_panel';
    case Camera = 'camera';
    case Recorder = 'recorder';
    case Other = 'other';
}
