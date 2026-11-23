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
use Inertia\Inertia;
use Inertia\Response;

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
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('admin/animals/Form', [
            'options' => $this->options(),
        ]);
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
            ->with('success', "Data hewan {$animal->name} berhasil ditambahkan.");
    }

    public function edit(Animal $animal): Response
    {
        $animal->load(['photos', 'medicalNotes']);

        return Inertia::render('admin/animals/Form', [
            'animal' => $animal,
            'options' => $this->options(),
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
            ->with('success', "Data hewan {$animal->name} berhasil diperbarui.");
    }

    public function destroy(Animal $animal): RedirectResponse
    {
        if ($animal->adoptionApplications()->exists()) {
            return back()->with('error', 'Hewan dengan riwayat pengajuan adopsi tidak dapat dihapus.');
        }

        foreach ($animal->photos as $photo) {
            $this->deleteStoredFile($photo->photo_url);
        }

        $animal->delete();

        return redirect()->route('admin.animals.index')
            ->with('success', 'Data hewan berhasil dihapus.');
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
        $notes = collect($request->input('medical_notes', []));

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
