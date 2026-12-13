<?php

namespace App\Http\Controllers;

use App\Enums\AnimalStatus;
use App\Models\Animal;
use Inertia\Inertia;
use Inertia\Response;

class MatchmakerController extends Controller
{
    /**
     * Kuis interaktif pencocokan hewan (Pet Matchmaker) berdasarkan profil rumah dan gaya hidup.
     */
    public function __invoke(): Response
    {
        $animals = Animal::query()
            ->with('photos')
            ->where('status', AnimalStatus::Available)
            ->orderByDesc('created_at')
            ->get()
            ->map(fn (Animal $animal) => [
                'id' => $animal->id,
                'name' => $animal->name,
                'registry_code' => $animal->registry_code,
                'species' => $animal->species,
                'breed' => $animal->breed,
                'gender' => $animal->gender,
                'age_months' => $animal->age_months,
                'size' => $animal->size,
                'weight_kg' => $animal->weight_kg,
                'description' => $animal->description,
                'health_status' => $animal->health_status,
                'vaccinated' => $animal->vaccinated,
                'sterilized' => $animal->sterilized,
                'microchipped' => $animal->microchipped,
                'status' => $animal->status,
                'shelter_location' => $animal->shelter_location,
                'likes' => $animal->likes,
                'photo_url' => $animal->primary_photo_url,
            ])
            ->values();

        return Inertia::render('catalog/Matchmaker', [
            'animals' => $animals,
        ]);
    }
}
