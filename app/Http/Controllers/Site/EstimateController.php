<?php

declare(strict_types=1);

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Services\Estimator;
use App\Support\Estimate;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

/**
 * Page « Estimer mon projet ».
 *
 * Formulaire en GET : il fonctionne sans JavaScript, et une estimation peut
 * se partager par son adresse. L'estimation calculée est gardée en session
 * pour préremplir la demande d'audit.
 */
class EstimateController extends Controller
{
    public const array SITUATIONS = ['wifi', 'link', 'starlink'];

    public function __invoke(Request $request, Estimator $estimator): View
    {
        $situation = in_array($request->query('situation'), self::SITUATIONS, true)
            ? $request->query('situation')
            : 'wifi';

        $estimates = [];
        $input = [];

        if ($request->has('calculer')) {
            $input = $this->validated($request, $situation);

            $estimates = match ($situation) {
                'wifi' => array_values(array_filter($estimator->wifi($input), fn ($value): bool => $value instanceof Estimate)),
                'link' => [$estimator->link($input)],
                'starlink' => [$estimator->starlink($input)],
            };

            // Repris dans la demande d'audit : le client n'a rien à réécrire.
            $request->session()->put('estimate', [
                'needs' => $estimates[0]->needs,
                'summary' => collect($estimates)->map(fn (Estimate $estimate): string => $estimate->summary())->implode("\n\n"),
            ]);
        }

        return view('site.estimate', [
            'situation' => $situation,
            'input' => $input,
            'estimates' => $estimates,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    protected function validated(Request $request, string $situation): array
    {
        $rules = match ($situation) {
            'wifi' => [
                'surface' => ['required', 'integer', 'min:10', 'max:3000'],
                'floors' => ['required', 'integer', 'min:1', 'max:6'],
                'access' => ['required', 'in:easy,medium,hard'],
            ],
            'link' => [
                'distance' => ['required', 'in:short,medium,long'],
                'visibility' => ['required', 'in:yes,no,unknown'],
            ],
            'starlink' => [
                'mount' => ['required', 'in:facade,roof,mast'],
            ],
        };

        $data = $request->validate($rules, attributes: __('site.estimate.attributes'));

        $flags = [
            'wifi' => ['thick_walls', 'outdoor', 'client_drilling', 'existing_lines'],
            'link' => ['remote_wifi'],
            'starlink' => ['has_kit', 'failover'],
        ][$situation];

        foreach ($flags as $flag) {
            $data[$flag] = $request->boolean($flag);
        }

        foreach (['surface', 'floors'] as $number) {
            if (isset($data[$number])) {
                $data[$number] = (int) $data[$number];
            }
        }

        return $data;
    }
}
