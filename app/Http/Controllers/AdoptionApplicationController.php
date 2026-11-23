<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAdoptionRequest;
use App\Models\AdoptionApplication;
use App\Models\Animal;
use App\Services\AdoptionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AdoptionApplicationController extends Controller
{
    public function __construct(private readonly AdoptionService $adoptions) {}

    /**
     * Daftar pengajuan adopsi milik pengguna yang sedang login.
     */
    public function index(Request $request): Response
    {
        $applications = $request->user()->adoptionApplications()
            ->with(['animal.photos', 'reviewer:id,name'])
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('adopter/MyAdoptions', [
            'applications' => $applications,
        ]);
    }

    /**
     * Halaman formulir pengajuan adopsi untuk hewan tertentu.
     */
    public function create(Request $request, Animal $animal): Response|RedirectResponse
    {
        if (! $animal->isAvailable()) {
            return redirect()->route('catalog.show', $animal)
                ->with('error', 'This companion is no longer available for adoption.');
        }

        $animal->load('photos');

        return Inertia::render('adopter/Apply', [
            'animal' => $animal,
        ]);
    }

    /**
     * Ajukan adopsi hewan yang berstatus available (FR-004).
     */
    public function store(StoreAdoptionRequest $request): RedirectResponse
    {
        $this->adoptions->submit($request->user(), $request->validated());

        return redirect()->route('adoptions.index')
            ->with('success', 'Your adoption request has been submitted and is awaiting review.');
    }

    /**
     * Batalkan pengajuan sendiri yang masih pending.
     */
    public function cancel(Request $request, AdoptionApplication $application): RedirectResponse
    {
        $this->adoptions->cancel($application, $request->user());

        return back()->with('success', 'Your adoption request has been cancelled.');
    }
}
