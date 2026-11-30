<?php

declare(strict_types=1);

namespace App\Http\Controllers\Site;

use App\Enums\PartnerType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Site\StoreQuoteRequest;
use App\Models\Municipality;
use App\Services\ContactRequestService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Demande de devis, pour tous les profils de clients.
 */
class QuoteController extends Controller
{
    public function __construct(
        protected ContactRequestService $requests,
    ) {}

    public function create(Request $request): View
    {
        $profile = $request->query('profil');

        // Arrivée depuis le simulateur : besoins cochés et estimation
        // recopiée dans le message, que le client peut compléter.
        $estimate = $request->query('estimation') ? $request->session()->get('estimate') : null;

        return view('site.quote.create', [
            'prefillNeeds' => $estimate['needs'] ?? [],
            'prefillMessage' => isset($estimate['summary'])
                ? __('site.estimate.quote_intro')."\n\n".$estimate['summary']
                : null,
            'profiles' => PartnerType::quoteOptions(),
            'needs' => StoreQuoteRequest::needOptions(),
            'municipalities' => Municipality::query()->covered()->ordered()->get(),
            // « Je suis électricien » sur l'accueil arrive ici avec le profil
            // déjà coché.
            'selectedProfile' => is_string($profile) && array_key_exists($profile, PartnerType::quoteOptions())
                ? $profile
                : null,
        ]);
    }

    public function store(StoreQuoteRequest $request): RedirectResponse
    {
        $quote = $this->requests->createPartnership($request->quoteData());

        return redirect()
            ->route('quote.create')
            ->with('status', __('site.quote.sent', ['reference' => $quote->reference]))
            ->with('status_variant', 'success');
    }
}
