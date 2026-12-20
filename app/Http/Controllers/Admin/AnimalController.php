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
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;
use RuntimeException;

class AnimalController extends Controller
{
    /**
     * Daftar hewan untuk manajemen admin/staff.
     */
    public function index(Request $request): Response
    {
        return $this->registry($request);
    }

    private function registry(Request $request, ?Animal $editingAnimal = null): Response
    {
        $animals = Animal::query()
            ->with('photos')
            ->withCount(['adoptionApplications as pending_applications_count' => fn ($query) => $query->where('status', 'pending')])
            ->when($request->input('search'), fn ($query, $search) => $query->where(fn ($q) => $q
                ->where('name', 'like', "%{$search}%")
                ->orWhere('registry_code', 'like', "%{$search}%")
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
            'editingAnimal' => $editingAnimal ?? $this->editingAnimal($request),
        ]);
    }

    public function create(Request $request): Response
    {
        return $this->registry($request);
    }

    public function store(AnimalRequest $request): RedirectResponse
    {
        $storedPhotos = $this->storePhotoFiles($request);

        $animal = DB::transaction(function () use ($request, $storedPhotos) {
            $animal = Animal::create([
                ...$request->safe()->except(['photos', 'medical_notes', 'removed_photo_ids']),
                'created_by' => $request->user()->id,
            ]);

            foreach ($storedPhotos as $photo) {
                $record = $animal->photos()->create([
                    'photo_url' => '/media/photos/pending',
                    'photo_data' => $photo['photo_data'],
                    'mime_type' => $photo['mime_type'],
                ]);

                $record->update(['photo_url' => "/media/photos/{$record->id}"]);
            }

            $this->syncMedicalNotes($request, $animal);

            return $animal;
        });

        return redirect()->route('admin.animals.index')
            ->with('success', "{$animal->name} has been added to the registry.");
    }

    public function edit(Request $request, Animal $animal): Response
    {
        $animal->load(['photos', 'medicalNotes']);

        return $this->registry($request, $animal);
    }

    public function update(AnimalRequest $request, Animal $animal): RedirectResponse
    {
        $storedPhotos = $this->storePhotoFiles($request);

        DB::transaction(function () use ($request, $animal, $storedPhotos) {
            $animal->update($request->safe()->except(['photos', 'medical_notes', 'removed_photo_ids']));

            $this->removePhotos($request, $animal);

            foreach ($storedPhotos as $photo) {
                $record = $animal->photos()->create([
                    'photo_url' => '/media/photos/pending',
                    'photo_data' => $photo['photo_data'],
                    'mime_type' => $photo['mime_type'],
                ]);

                $record->update(['photo_url' => "/media/photos/{$record->id}"]);
            }

            $this->syncMedicalNotes($request, $animal);
        });

        return redirect()->route('admin.animals.index')
            ->with('success', "{$animal->name}'s record has been updated.");
    }

    public function destroy(Animal $animal): RedirectResponse
    {
        $deleted = DB::transaction(function () use ($animal): bool {
            $locked = Animal::query()
                ->whereKey($animal->getKey())
                ->lockForUpdate()
                ->first();

            if ($locked === null || $locked->adoptionApplications()->exists()) {
                return false;
            }

            $locked->delete();

            return true;
        });

        if (! $deleted) {
            return back()->with('error', 'Animals with adoption application history cannot be deleted.');
        }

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
     * Keep uploaded photos in the database next to the animal record. A
     * container filesystem is not shared between Vercel instances, so a
     * /storage/... file could disappear while the record still exists.
     *
     * @return array<int, array{photo_data: string, mime_type: string}>
     */
    private function storePhotoFiles(AnimalRequest $request): array
    {
        $photos = [];

        foreach ($request->file('photos', []) as $photo) {
            $bytes = file_get_contents($photo->getRealPath());

            if ($bytes === false) {
                throw new RuntimeException('Unable to read the animal photo.');
            }

            $photos[] = [
                'photo_data' => base64_encode($bytes),
                'mime_type' => $photo->getMimeType() ?: 'application/octet-stream',
            ];
        }

        return $photos;
    }

    private function removePhotos(AnimalRequest $request, Animal $animal): void
    {
        $ids = $request->input('removed_photo_ids', []);

        $animal->photos()->whereIn('id', $ids)->delete();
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
}
