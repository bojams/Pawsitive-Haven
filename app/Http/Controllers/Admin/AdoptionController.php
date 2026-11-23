<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AdoptionStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\ReviewAdoptionRequest;
use App\Models\AdoptionApplication;
use App\Models\Animal;
use App\Services\AdoptionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AdoptionController extends Controller
{
    public function __construct(private readonly AdoptionService $adoptions) {}

    /**
     * Daftar semua pengajuan adopsi untuk diverifikasi admin/staff.
     */
    public function index(Request $request): Response
    {
        $applications = AdoptionApplication::query()
            ->with(['animal.photos', 'applicant:id,name,email,phone', 'reviewer:id,name'])
            ->when($request->input('status'), fn ($query, $status) => $query->where('status', $status))
            ->when($request->input('species'), fn ($query, $species) => $query->whereHas('animal', fn ($sub) => $sub->where('species', $species)))
            ->when($request->input('search'), fn ($query, $search) => $query->where(fn ($q) => $q
                ->whereHas('applicant', fn ($sub) => $sub->where('name', 'like', "%{$search}%"))
                ->orWhereHas('animal', fn ($sub) => $sub->where('name', 'like', "%{$search}%"))
                ->orWhere('id', 'like', "%{$search}%")))
            ->latest()
            ->paginate(5)
            ->withQueryString();

        return Inertia::render('admin/adoptions/Index', [
            'applications' => $applications,
            'filters' => $request->only(['search', 'status', 'species']),
            'statusOptions' => collect(AdoptionStatus::cases())->map(fn ($s) => ['value' => $s->value, 'label' => $s->label()]),
            'speciesOptions' => Animal::query()->distinct()->orderBy('species')->pluck('species'),
            'pendingCount' => AdoptionApplication::where('status', AdoptionStatus::Pending)->count(),
        ]);
    }

    /**
     * Detail verifikasi satu pengajuan (FR-004).
     */
    public function show(AdoptionApplication $application): Response
    {
        $application->load(['animal.photos', 'applicant:id,name,email,phone', 'reviewer:id,name']);

        return Inertia::render('admin/adoptions/Verify', [
            'application' => $application,
        ]);
    }

    /**
     * Verifikasi pengajuan: setujui atau tolak beserta catatan review (FR-004).
     */
    public function review(ReviewAdoptionRequest $request, AdoptionApplication $application): RedirectResponse
    {
        $this->adoptions->review(
            $application,
            $request->user(),
            AdoptionStatus::from($request->validated('status')),
            $request->validated('review_notes'),
        );

        return back()->with('success', 'The adoption application has been reviewed.');
    }
}
