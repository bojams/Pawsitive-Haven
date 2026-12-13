<?php

namespace App\Http\Middleware;

use App\Enums\AdoptionStatus;
use App\Models\AdoptionApplication;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $user = $request->user();

        // Bridge classic Laravel session flashes into Inertia's one-time flash
        // payload so the frontend can toast them (and only once).
        if ($success = $request->session()->get('success')) {
            Inertia::flash('success', $success);
        }

        if ($error = $request->session()->get('error')) {
            Inertia::flash('error', $error);
        }

        return [
            ...parent::share($request),
            'name' => config('app.name'),
            'auth' => [
                'user' => $user,
            ],
            'pendingApplicationsCount' => $user?->isStaff()
                ? AdoptionApplication::where('status', AdoptionStatus::Pending)->count()
                : 0,
            'favoriteAnimalIds' => $user !== null
                ? $user->favoriteAnimals()->pluck('animals.id')->all()
                : [],
            'sidebarOpen' => ! $request->hasCookie('sidebar_state') || $request->cookie('sidebar_state') === 'true',
            'flash' => [
                'success' => $request->session()->get('success'),
                'error' => $request->session()->get('error'),
            ],
        ];
    }
}
