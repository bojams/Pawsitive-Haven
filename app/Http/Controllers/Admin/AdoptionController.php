<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AdoptionStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\ReviewAdoptionRequest;
use App\Models\AdoptionApplication;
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
            ->when($request->input('search'), fn ($query, $search) => $query->where(fn ($q) => $q
                ->whereHas('applicant', fn ($sub) => $sub->where('name', 'like', "%{$search}%"))
                ->orWhereHas('animal', fn ($sub) => $sub->where('name', 'like', "%{$search}%"))))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('admin/adoptions/Index', [
            'applications' => $applications,
            'filters' => $request->only(['search', 'status']),
            'statusOptions' => collect(AdoptionStatus::cases())->map(fn ($s) => ['value' => $s->value, 'label' => $s->label()]),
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

        return back()->with('success', 'Pengajuan adopsi berhasil diverifikasi.');
    }
}
