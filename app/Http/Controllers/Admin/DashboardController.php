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

        $sixMonthsStart = now()->subMonthsNoOverflow(5)->startOfMonth();
        $approvedRecords = AdoptionApplication::query()
            ->where('status', AdoptionStatus::Approved)
            ->where('updated_at', '>=', $sixMonthsStart)
            ->get(['updated_at']);

        $monthlyCounts = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonthsNoOverflow($i);
            $monthlyCounts[$month->format('Y-m')] = [
                'month' => $month->format('M'),
                'count' => 0,
            ];
        }

        foreach ($approvedRecords as $record) {
            $key = $record->updated_at?->format('Y-m');
            if ($key !== null && isset($monthlyCounts[$key])) {
                $monthlyCounts[$key]['count']++;
            }
        }

        $approvedTotal = AdoptionApplication::where('status', AdoptionStatus::Approved)->count();
        $rejectedTotal = AdoptionApplication::where('status', AdoptionStatus::Rejected)->count();
        $reviewedTotal = $approvedTotal + $rejectedTotal;

        $speciesBreakdown = Animal::query()
            ->selectRaw('species, count(*) as total')
            ->groupBy('species')
            ->orderByDesc('total')
            ->get()
            ->map(fn (Animal $row) => [
                'species' => $row->species,
                'count' => (int) $row->getAttribute('total'),
            ])
            ->values()
            ->all();

        $statusBreakdown = collect(AnimalStatus::cases())
            ->map(fn (AnimalStatus $status) => [
                'status' => $status->value,
                'label' => $status->label(),
                'count' => Animal::where('status', $status)->count(),
            ])
            ->all();

        return Inertia::render('admin/Dashboard', [
            'stats' => $stats,
            'recentApplications' => $recentApplications,
            'analytics' => [
                'monthly_adoptions' => array_values($monthlyCounts),
                'species_breakdown' => $speciesBreakdown,
                'status_breakdown' => $statusBreakdown,
                'approval_rate' => $reviewedTotal > 0 ? (int) round(($approvedTotal / $reviewedTotal) * 100) : 0,
                'reviewed_total' => $reviewedTotal,
            ],
        ]);
    }
}
