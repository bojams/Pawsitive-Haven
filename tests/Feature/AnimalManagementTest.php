<?php

use App\Models\AdoptionApplication;
use App\Models\Animal;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Inertia\Testing\AssertableInertia as Assert;

test('guests cannot access animal management', function () {
    $this->get(route('admin.animals.index'))->assertRedirect(route('login'));
});

test('adopters cannot manage animals', function () {
    $adopter = User::factory()->create();

    $this->actingAs($adopter)->get(route('admin.animals.index'))->assertForbidden();
    $this->actingAs($adopter)->post(route('admin.animals.store'), [])->assertForbidden();
});

test('staff can create an animal with photos and medical notes', function () {
    $staff = User::factory()->staff()->create();
    $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==');

    $response = $this->actingAs($staff)->post(route('admin.animals.store'), [
        'name' => 'Milo',
        'species' => 'Kucing',
        'gender' => 'male',
        'status' => 'available',
        'vaccinated' => true,
        'sterilized' => false,
        'photos' => [UploadedFile::fake()->createWithContent('milo.png', $png)],
        'medical_notes' => [
            ['note_date' => '2026-11-01', 'note' => 'Pemeriksaan awal.'],
        ],
    ]);

    $response->assertRedirect(route('admin.animals.index'));

    $animal = Animal::where('name', 'Milo')->first();
    $photo = $animal->photos->first();

    expect($animal)->not->toBeNull()
        ->and($animal->created_by)->toBe($staff->id)
        ->and($animal->photos)->toHaveCount(1)
        ->and($animal->medicalNotes)->toHaveCount(1)
        ->and($photo->photo_url)->toBe('/media/photos/'.$photo->id)
        ->and(base64_decode($photo->photo_data, true))->toBe($png)
        ->and($photo->mime_type)->toBe('image/png');
});

test('uploaded animal photos are served with their record', function () {
    $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==');
    $animal = Animal::factory()->create();
    $photo = $animal->photos()->create([
        'photo_url' => '/media/photos/pending',
        'photo_data' => base64_encode($png),
        'mime_type' => 'image/png',
    ]);
    $photo->update(['photo_url' => "/media/photos/{$photo->id}"]);

    $this->get($photo->photo_url)
        ->assertOk()
        ->assertHeader('Content-Type', 'image/png')
        ->assertContent($png);
});

test('animal creation validates required fields', function () {
    $staff = User::factory()->staff()->create();

    $this->actingAs($staff)
        ->post(route('admin.animals.store'), ['name' => ''])
        ->assertSessionHasErrors(['name', 'species', 'gender', 'status']);
});

test('staff can update an animal and sync medical notes', function () {
    $staff = User::factory()->staff()->create();
    $animal = Animal::factory()->create(['created_by' => $staff->id]);
    $note = $animal->medicalNotes()->create(['note_date' => '2026-10-01', 'note' => 'Lama.']);
    $animal->medicalNotes()->create(['note_date' => '2026-10-05', 'note' => 'Akan dihapus.']);

    $this->actingAs($staff)->put(route('admin.animals.update', $animal), [
        'name' => 'Nama Baru',
        'species' => $animal->species,
        'gender' => $animal->gender->value,
        'status' => 'foster',
        'medical_notes' => [
            ['id' => $note->id, 'note_date' => '2026-10-01', 'note' => 'Diperbarui.'],
        ],
    ])->assertRedirect(route('admin.animals.index'));

    $animal->refresh();

    expect($animal->name)->toBe('Nama Baru')
        ->and($animal->status->value)->toBe('foster')
        ->and($animal->medicalNotes)->toHaveCount(1)
        ->and($animal->medicalNotes->first()->note)->toBe('Diperbarui.');
});

test('staff can delete an animal without applications', function () {
    $staff = User::factory()->staff()->create();
    $animal = Animal::factory()->create();

    $this->actingAs($staff)
        ->delete(route('admin.animals.destroy', $animal))
        ->assertRedirect(route('admin.animals.index'));

    $this->assertDatabaseMissing('animals', ['id' => $animal->id]);
});

test('animal with adoption history cannot be deleted', function () {
    $staff = User::factory()->staff()->create();
    $application = AdoptionApplication::factory()->create();

    $this->actingAs($staff)
        ->delete(route('admin.animals.destroy', $application->animal))
        ->assertSessionHas('error');

    $this->assertDatabaseHas('animals', ['id' => $application->animal_id]);
});

test('updating an animal rejects exceeding 6 total photos', function () {
    $staff = User::factory()->staff()->create();
    $animal = Animal::factory()->create(['created_by' => $staff->id]);
    $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==');

    for ($i = 0; $i < 5; $i++) {
        $animal->photos()->create(['photo_url' => "/images/animals/photo-{$i}.jpg"]);
    }

    $this->actingAs($staff)->put(route('admin.animals.update', $animal), [
        'name' => $animal->name,
        'species' => $animal->species,
        'gender' => $animal->gender->value,
        'status' => $animal->status->value,
        'photos' => [
            UploadedFile::fake()->createWithContent('extra-1.png', $png),
            UploadedFile::fake()->createWithContent('extra-2.png', $png),
        ],
    ])->assertSessionHasErrors('photos');

    expect($animal->photos()->count())->toBe(5);
});

test('animal registry filters by search including registry code and status', function () {
    $staff = User::factory()->staff()->create();
    $match = Animal::factory()->create([
        'name' => 'Barnaby',
        'registry_code' => 'PH-9901',
        'status' => 'available',
    ]);
    Animal::factory()->create([
        'name' => 'Mochi',
        'registry_code' => 'PH-9902',
        'status' => 'adopted',
    ]);

    $this->actingAs($staff)
        ->get(route('admin.animals.index', ['search' => 'PH-9901']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('animals.data', 1)
            ->where('animals.data.0.id', $match->id)
            ->where('filters.search', 'PH-9901'));

    $this->actingAs($staff)
        ->get(route('admin.animals.index', ['status' => 'adopted']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('animals.data', 1)
            ->where('animals.data.0.name', 'Mochi')
            ->where('filters.status', 'adopted'));

    $indexVue = file_get_contents(resource_path('js/pages/admin/animals/Index.vue'));
    expect($indexVue)->toContain('Search by name, code, species, or breed...');
});
