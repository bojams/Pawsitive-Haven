<?php

namespace App\Http\Controllers\Admin;

use App\Enums\AnimalGender;
use App\Enums\AnimalSize;
use App\Enums\AnimalStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AnimalRequest;
use App\Models\Animal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;
use RuntimeException;
use Throwable;

class AnimalController extends Controller
{
    /**
     * Daftar hewan untuk manajemen admin/staff.
     */
    public function index(Request $request): Response
    {
        $animals = Animal::query()
            ->with('photos')
            ->withCount(['adoptionApplications as pending_applications_count' => fn ($query) => $query->where('status', 'pending')])
            ->when($request->input('search'), fn ($query, $search) => $query->where(fn ($q) => $q
                ->where('name', 'like', "%{$search}%")
                ->orWhere('species', 'like', "%{$search}%")
                ->orWhere('breed', 'like', "%{$search}%")))
            ->when($request->input('status'), fn ($query, $status) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('admin/animals/Index', [
            'animals' => $animals,
            'filters' => $request->only(['search', 'status']),
            'statusOptions' => collect(AnimalStatus::cases())->map(fn ($s) => ['value' => $s->value, 'label' => $s->label()]),
            'options' => $this->options(),
            'editingAnimal' => $this->editingAnimal($request),
        ]);
    }

    public function create(Request $request): Response
    {
        return $this->index($request);
    }

    public function store(AnimalRequest $request): RedirectResponse
    {
        $storedPaths = $this->storePhotoFiles($request);

        try {
            $animal = DB::transaction(function () use ($request, $storedPaths) {
                $animal = Animal::create([
                    ...$request->safe()->except(['photos', 'medical_notes', 'removed_photo_ids']),
                    'created_by' => $request->user()->id,
                ]);

                foreach ($storedPaths as $path) {
                    $animal->photos()->create(['photo_url' => Storage::url($path)]);
                }

                $this->syncMedicalNotes($request, $animal);

                return $animal;
            });
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($storedPaths);

            throw $exception;
        }

        return redirect()->route('admin.animals.index')
            ->with('success', "{$animal->name} has been added to the registry.");
    }

    public function edit(Request $request, Animal $animal): Response
    {
        $animal->load(['photos', 'medicalNotes']);

        return Inertia::render('admin/animals/Index', [
            'animals' => Animal::query()->with('photos')->latest()->paginate(10)->withQueryString(),
            'filters' => $request->only(['search', 'status']),
            'statusOptions' => collect(AnimalStatus::cases())->map(fn ($s) => ['value' => $s->value, 'label' => $s->label()]),
            'options' => $this->options(),
            'editingAnimal' => $animal,
        ]);
    }

    public function update(AnimalRequest $request, Animal $animal): RedirectResponse
    {
        $storedPaths = $this->storePhotoFiles($request);

        try {
            DB::transaction(function () use ($request, $animal, $storedPaths) {
                $animal->update($request->safe()->except(['photos', 'medical_notes', 'removed_photo_ids']));

                $this->removePhotos($request, $animal);

                foreach ($storedPaths as $path) {
                    $animal->photos()->create(['photo_url' => Storage::url($path)]);
                }

                $this->syncMedicalNotes($request, $animal);
            });
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($storedPaths);

            throw $exception;
        }

        return redirect()->route('admin.animals.index')
            ->with('success', "{$animal->name}'s record has been updated.");
    }

    public function destroy(Animal $animal): RedirectResponse
    {
        $storedPaths = DB::transaction(function () use ($animal): array {
            $locked = Animal::query()
                ->whereKey($animal->getKey())
                ->lockForUpdate()
                ->first();

            if ($locked === null || $locked->adoptionApplications()->exists()) {
                return [];
            }

            $paths = $locked->photos
                ->map(fn ($photo) => $this->storagePath($photo->photo_url))
                ->filter()
                ->values()
                ->all();

            $locked->delete();

            return $paths;
        });

        if ($storedPaths === [] && Animal::query()->whereKey($animal->getKey())->exists()) {
            return back()->with('error', 'Animals with adoption application history cannot be deleted.');
        }

        Storage::disk('public')->delete($storedPaths);

        return redirect()->route('admin.animals.index')
            ->with('success', 'The animal record has been deleted.');
    }

    private function editingAnimal(Request $request): ?Animal
    {
        $id = $request->input('edit');

        if (! is_string($id) || ! Str::isUuid($id)) {
            return null;
        }

        return Animal::with(['photos', 'medicalNotes'])->find($id);
    }

    /**
     * @return array<string, array<int, array{value: string, label: string}>>
     */
    private function options(): array
    {
        return [
            'genders' => collect(AnimalGender::cases())->map(fn ($g) => ['value' => $g->value, 'label' => $g->label()])->all(),
            'sizes' => collect(AnimalSize::cases())->map(fn ($s) => ['value' => $s->value, 'label' => $s->label()])->all(),
            'statuses' => collect(AnimalStatus::cases())->map(fn ($s) => ['value' => $s->value, 'label' => $s->label()])->all(),
        ];
    }

    /**
     * Store uploaded photos before opening the database transaction so a
     * rollback can clean up every file that was already written.
     *
     * @return array<int, string>
     */
    private function storePhotoFiles(AnimalRequest $request): array
    {
        $paths = [];

        foreach ($request->file('photos', []) as $photo) {
            $path = $photo->store('animals', 'public');

            if ($path === false) {
                Storage::disk('public')->delete($paths);
                throw new RuntimeException('Unable to store the animal photo.');
            }

            $paths[] = $path;
        }

        return $paths;
    }

    private function removePhotos(AnimalRequest $request, Animal $animal): void
    {
        $ids = $request->input('removed_photo_ids', []);

        $animal->photos()->whereIn('id', $ids)->get()->each(function ($photo) {
            $this->deleteStoredFile($photo->photo_url);
            $photo->delete();
        });
    }

    private function syncMedicalNotes(AnimalRequest $request, Animal $animal): void
    {
        $notes = $request->collect('medical_notes');

        $animal->medicalNotes()
            ->whereNotIn('id', $notes->pluck('id')->filter())
            ->delete();

        foreach ($notes as $note) {
            if (! empty($note['id'])) {
                $animal->medicalNotes()->where('id', $note['id'])->update([
                    'note_date' => $note['note_date'],
                    'note' => $note['note'],
                ]);
            } else {
                $animal->medicalNotes()->create([
                    'note_date' => $note['note_date'],
                    'note' => $note['note'],
                ]);
            }
        }
    }

    private function deleteStoredFile(string $url): void
    {
        $path = $this->storagePath($url);

        if ($path !== null) {
            Storage::disk('public')->delete($path);
        }
    }

    private function storagePath(string $url): ?string
    {
        return str_starts_with($url, '/storage/')
            ? str_replace('/storage/', '', $url)
            : null;
    }
}
