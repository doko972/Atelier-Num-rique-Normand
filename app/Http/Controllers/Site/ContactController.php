<?php

declare(strict_types=1);

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Http\Requests\Site\StoreContactRequest;
use App\Models\Location;
use App\Models\Municipality;
use App\Services\ContactRequestService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * Formulaires de contact et de partenariat.
 */
class ContactController extends Controller
{
    public function __construct(
        protected ContactRequestService $requests,
    ) {}

    public function create(): View
    {
        return view('site.contact.create', [
            'municipalities' => Municipality::query()->covered()->ordered()->get(),
            'locations' => Location::query()->active()->with('municipality')->get(),
        ]);
    }

    public function store(StoreContactRequest $request): RedirectResponse
    {
        $contact = $this->requests->createContact($request->contactData());

        return redirect()
            ->route('contact.create')
            ->with('status', __('site.contact.sent', ['reference' => $contact->reference]))
            ->with('status_variant', 'success');
    }
}
