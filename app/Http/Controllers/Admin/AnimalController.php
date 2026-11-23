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
        $animal = DB::transaction(function () use ($request) {
            $animal = Animal::create([
                ...$request->safe()->except(['photos', 'medical_notes', 'removed_photo_ids']),
                'created_by' => $request->user()->id,
            ]);

            $this->storePhotos($request, $animal);
            $this->syncMedicalNotes($request, $animal);

            return $animal;
        });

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
        DB::transaction(function () use ($request, $animal) {
            $animal->update($request->safe()->except(['photos', 'medical_notes', 'removed_photo_ids']));

            $this->removePhotos($request, $animal);
            $this->storePhotos($request, $animal);
            $this->syncMedicalNotes($request, $animal);
        });

        return redirect()->route('admin.animals.index')
            ->with('success', "{$animal->name}'s record has been updated.");
    }

    public function destroy(Animal $animal): RedirectResponse
    {
        if ($animal->adoptionApplications()->exists()) {
            return back()->with('error', 'Animals with adoption application history cannot be deleted.');
        }

        foreach ($animal->photos as $photo) {
            $this->deleteStoredFile($photo->photo_url);
        }

        $animal->delete();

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

    private function storePhotos(AnimalRequest $request, Animal $animal): void
    {
        foreach ($request->file('photos', []) as $photo) {
            $path = $photo->store('animals', 'public');

            if ($path === false) {
                throw new RuntimeException('Unable to store the animal photo.');
            }

            $animal->photos()->create(['photo_url' => Storage::url($path)]);
        }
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
            $animal->medicalNotes()->updateOrCreate(
                ['id' => $note['id'] ?? null],
                ['note_date' => $note['note_date'], 'note' => $note['note']],
            );
        }
    }

    private function deleteStoredFile(string $url): void
    {
        if (str_starts_with($url, '/storage/')) {
            Storage::disk('public')->delete(str_replace('/storage/', '', $url));
        }
    }
}
