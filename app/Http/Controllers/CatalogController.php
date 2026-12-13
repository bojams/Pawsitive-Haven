<?php

namespace App\Http\Controllers;

use App\Enums\AdoptionStatus;
use App\Enums\AnimalGender;
use App\Enums\AnimalSize;
use App\Enums\AnimalStatus;
use App\Models\Animal;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CatalogController extends Controller
{
    /**
     * Katalog publik: pencarian, filter, sorting, dan pagination (FR-003).
     */
    public function index(Request $request): Response
    {
        $filters = $request->only(['search', 'species', 'gender', 'size', 'status', 'sort']);

        $animals = Animal::query()
            ->with('photos')
            ->when($filters['search'] ?? null, fn ($query, $search) => $query->where(fn ($q) => $q
                ->where('name', 'like', "%{$search}%")
                ->orWhere('breed', 'like', "%{$search}%")
                ->orWhere('species', 'like', "%{$search}%")))
            ->when($filters['species'] ?? null, fn ($query, $species) => $query->where('species', $species))
            ->when($filters['gender'] ?? null, fn ($query, $gender) => $query->where('gender', $gender))
            ->when($filters['size'] ?? null, fn ($query, $size) => $query->where('size', $size))
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['sort'] ?? 'newest', function ($query, $sort) {
                match ($sort) {
                    'name' => $query->orderBy('name'),
                    'oldest' => $query->orderBy('created_at'),
                    'popular' => $query->orderByDesc('views'),
                    default => $query->orderByDesc('created_at'),
                };
            })
            ->paginate(12)
            ->withQueryString()
            ->through(fn (Animal $animal) => [
                'id' => $animal->id,
                'name' => $animal->name,
                'registry_code' => $animal->registry_code,
                'species' => $animal->species,
                'breed' => $animal->breed,
                'gender' => $animal->gender,
                'age_months' => $animal->age_months,
                'size' => $animal->size,
                'weight_kg' => $animal->weight_kg,
                'status' => $animal->status,
                'vaccinated' => $animal->vaccinated,
                'sterilized' => $animal->sterilized,
                'microchipped' => $animal->microchipped,
                'health_status' => $animal->health_status,
                'shelter_location' => $animal->shelter_location,
                'likes' => $animal->likes,
                'photo_url' => $animal->primary_photo_url,
            ]);

        return Inertia::render('catalog/Index', [
            'animals' => $animals,
            'filters' => $filters,
            'speciesOptions' => Animal::query()->distinct()->orderBy('species')->pluck('species'),
            'options' => [
                'genders' => collect(AnimalGender::cases())->map(fn ($g) => ['value' => $g->value, 'label' => $g->label()]),
                'sizes' => collect(AnimalSize::cases())->map(fn ($s) => ['value' => $s->value, 'label' => $s->label()]),
                'statuses' => collect(AnimalStatus::cases())->map(fn ($s) => ['value' => $s->value, 'label' => $s->label()]),
            ],
        ]);
    }

    /**
     * Detail hewan publik, menambah jumlah views.
     */
    public function show(Request $request, Animal $animal): Response
    {
        Animal::whereKey($animal->id)->increment('views');

        $relations = ['photos'];
        if ($request->user() && in_array($request->user()->role?->value, ['admin', 'staff'], true)) {
            $relations = ['photos', 'medicalNotes', 'creator:id,name'];
        }

        $animal->load($relations);

        $userApplication = null;

        if ($request->user()) {
            $userApplication = $request->user()->adoptionApplications()
                ->where('animal_id', $animal->id)
                ->whereIn('status', [AdoptionStatus::Pending, AdoptionStatus::Approved])
                ->latest()
                ->first(['id', 'status', 'review_notes', 'reviewed_by', 'updated_at']);

            $userApplication?->load('reviewer:id,name');
        }

        return Inertia::render('catalog/Show', [
            'animal' => $animal,
            'userApplication' => $userApplication,
        ]);
    }
}
