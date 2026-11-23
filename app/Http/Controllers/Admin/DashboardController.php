<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AdoptionStatus;
use App\Enums\AnimalStatus;
use App\Http\Controllers\Controller;
use App\Models\AdoptionApplication;
use App\Models\Animal;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * Ringkasan statistik shelter (FR-005).
     */
    public function __invoke(): Response
    {
        $stats = [
            'total_animals' => Animal::count(),
            'available_animals' => Animal::where('status', AnimalStatus::Available)->count(),
            'adopted_animals' => Animal::where('status', AnimalStatus::Adopted)->count(),
            'pending_applications' => AdoptionApplication::where('status', AdoptionStatus::Pending)->count(),
            'adoptions_this_month' => AdoptionApplication::where('status', AdoptionStatus::Approved)
                ->where('updated_at', '>=', now()->startOfMonth())
                ->count(),
        ];

        $recentApplications = AdoptionApplication::with(['animal:id,name,species', 'applicant:id,name'])
            ->where('status', AdoptionStatus::Pending)
            ->latest()
            ->take(5)
            ->get();

        $speciesCounts = Animal::query()
            ->selectRaw('species, count(*) as total')
            ->groupBy('species')
            ->orderByDesc('total')
            ->get();

        return Inertia::render('admin/Dashboard', [
            'stats' => $stats,
            'recentApplications' => $recentApplications,
            'speciesCounts' => $speciesCounts,
        ]);
    }
}
