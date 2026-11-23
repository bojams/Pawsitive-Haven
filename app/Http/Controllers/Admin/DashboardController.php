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
        $adoptionsThisMonth = AdoptionApplication::where('status', AdoptionStatus::Approved)
            ->where('updated_at', '>=', now()->startOfMonth())
            ->count();

        $adoptionsLastMonth = AdoptionApplication::where('status', AdoptionStatus::Approved)
            ->whereBetween('updated_at', [now()->subMonthNoOverflow()->startOfMonth(), now()->subMonthNoOverflow()->endOfMonth()])
            ->count();

        $stats = [
            'total_animals' => Animal::count(),
            'available_animals' => Animal::where('status', AnimalStatus::Available)->count(),
            'adopted_animals' => Animal::where('status', AnimalStatus::Adopted)->count(),
            'pending_applications' => AdoptionApplication::where('status', AdoptionStatus::Pending)->count(),
            'adoptions_this_month' => $adoptionsThisMonth,
            'adoptions_last_month' => $adoptionsLastMonth,
        ];

        $recentApplications = AdoptionApplication::with(['animal:id,name,species', 'applicant:id,name'])
            ->latest()
            ->take(5)
            ->get();

        return Inertia::render('admin/Dashboard', [
            'stats' => $stats,
            'recentApplications' => $recentApplications,
        ]);
    }
}
