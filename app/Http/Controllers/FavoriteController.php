<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class FavoriteController extends Controller
{
    /**
     * Daftar hewan favorit yang disimpan oleh pengguna yang sedang login.
     */
    public function index(Request $request): Response
    {
        $animals = $request->user()
            ->favoriteAnimals()
            ->with('photos')
            ->orderByDesc('animal_favorites.created_at')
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

        return Inertia::render('adopter/Saved', [
            'animals' => $animals,
        ]);
    }

    /**
     * Tambah atau hapus hewan dari daftar favorit sekaligus sinkronkan jumlah likes.
     */
    public function toggle(Request $request, Animal $animal): RedirectResponse
    {
        $user = $request->user();

        $added = DB::transaction(function () use ($user, $animal): bool {
            $lockedAnimal = Animal::query()
                ->whereKey($animal->id)
                ->lockForUpdate()
                ->firstOrFail();

            $exists = DB::table('animal_favorites')
                ->where('user_id', $user->id)
                ->where('animal_id', $lockedAnimal->id)
                ->exists();

            if ($exists) {
                DB::table('animal_favorites')
                    ->where('user_id', $user->id)
                    ->where('animal_id', $lockedAnimal->id)
                    ->delete();
                $added = false;
            } else {
                DB::table('animal_favorites')->insert([
                    'id' => (string) Str::uuid(),
                    'user_id' => $user->id,
                    'animal_id' => $lockedAnimal->id,
                    'created_at' => now(),
                ]);
                $added = true;
            }

            $likesCount = DB::table('animal_favorites')
                ->where('animal_id', $lockedAnimal->id)
                ->count();

            $lockedAnimal->forceFill(['likes' => $likesCount])->save();

            return $added;
        });

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => $added
                ? "{$animal->name} saved to your favorites."
                : "{$animal->name} removed from favorites.",
        ]);

        return back();
    }
}
