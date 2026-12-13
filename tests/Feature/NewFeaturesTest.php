<?php

use App\Models\AdoptionApplication;
use App\Models\Animal;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Inertia\Testing\AssertableInertia as Assert;

test('authenticated user can toggle favorite and view saved companions', function () {
    $user = User::factory()->create();
    $animal = Animal::factory()->create(['likes' => 0]);

    $this->actingAs($user)
        ->post(route('favorites.toggle', $animal))
        ->assertRedirect();

    expect($animal->fresh()->likes)->toBe(1)
        ->and($user->favoriteAnimals()->whereKey($animal->id)->exists())->toBeTrue();

    $this->actingAs($user)
        ->get(route('favorites.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('adopter/Saved')
            ->has('animals.data', 1)
            ->where('animals.data.0.id', $animal->id)
            ->where('favoriteAnimalIds.0', $animal->id));

    $this->actingAs($user)
        ->post(route('favorites.toggle', $animal))
        ->assertRedirect();

    expect($animal->fresh()->likes)->toBe(0)
        ->and($user->favoriteAnimals()->whereKey($animal->id)->exists())->toBeFalse();
});

test('guests cannot toggle favorites or view saved companions', function () {
    $animal = Animal::factory()->create();

    $this->post(route('favorites.toggle', $animal))->assertRedirect(route('login'));
    $this->get(route('favorites.index'))->assertRedirect(route('login'));
});

test('matchmaker page lists only available companions', function () {
    $available = Animal::factory()->create();
    Animal::factory()->adopted()->create();

    $this->get(route('matchmaker.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('catalog/Matchmaker')
            ->has('animals', 1)
            ->where('animals.0.id', $available->id));
});

test('approved adoption certificate is accessible to owner and staff but blocked otherwise', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $staff = User::factory()->staff()->create();

    $approved = AdoptionApplication::factory()->approved()->create(['applicant_id' => $owner->id]);
    $pending = AdoptionApplication::factory()->create(['applicant_id' => $owner->id]);

    $this->actingAs($owner)
        ->get(route('adoptions.certificate', $approved))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('adopter/Certificate')
            ->where('application.id', $approved->id));

    $this->actingAs($staff)
        ->get(route('adoptions.certificate', $approved))
        ->assertOk();

    $this->actingAs($other)
        ->get(route('adoptions.certificate', $approved))
        ->assertForbidden();

    $this->actingAs($owner)
        ->get(route('adoptions.certificate', $pending))
        ->assertForbidden();
});

test('staff can export animals and adoptions csv while adopters are forbidden', function () {
    $staff = User::factory()->staff()->create();
    $adopter = User::factory()->create();
    $animal = Animal::factory()->create(['name' => '=SUM(1,2)']);
    AdoptionApplication::factory()->create(['animal_id' => $animal->id]);

    $this->actingAs($adopter)->get(route('admin.export.animals'))->assertForbidden();
    $this->actingAs($adopter)->get(route('admin.export.adoptions'))->assertForbidden();

    $animalsCsv = $this->actingAs($staff)->get(route('admin.export.animals'));
    $animalsCsv->assertOk();
    expect($animalsCsv->headers->get('Content-Type'))->toContain('text/csv')
        ->and($animalsCsv->streamedContent())->toContain("'=SUM(1,2)");

    $adoptionsCsv = $this->actingAs($staff)->get(route('admin.export.adoptions'));
    $adoptionsCsv->assertOk();
    expect($adoptionsCsv->headers->get('Content-Type'))->toContain('text/csv')
        ->and($adoptionsCsv->streamedContent())->toContain("'=SUM(1,2)");
});

test('admin dashboard exposes adoption analytics payload', function () {
    $staff = User::factory()->staff()->create();
    AdoptionApplication::factory()->approved()->create();
    AdoptionApplication::factory()->rejected()->create();

    $this->actingAs($staff)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/Dashboard')
            ->has('analytics.monthly_adoptions', 6)
            ->has('analytics.species_breakdown')
            ->has('analytics.status_breakdown', 4)
            ->where('analytics.approval_rate', 50)
            ->where('analytics.reviewed_total', 2));
});

test('staff can update an animal using post with _method PUT and uploaded photos', function () {
    $staff = User::factory()->staff()->create();
    $animal = Animal::factory()->create(['created_by' => $staff->id, 'name' => 'Before']);
    $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==');

    $this->actingAs($staff)->post(route('admin.animals.update', $animal), [
        '_method' => 'PUT',
        'name' => 'After',
        'species' => $animal->species,
        'gender' => $animal->gender->value,
        'status' => $animal->status->value,
        'photos' => [UploadedFile::fake()->createWithContent('after.png', $png)],
    ])->assertRedirect(route('admin.animals.index'));

    expect($animal->fresh()->name)->toBe('After')
        ->and($animal->fresh()->photos)->toHaveCount(1);
});

test('frontend pass-2 bug fixes remain intact', function () {
    $usersIndex = file_get_contents(resource_path('js/pages/admin/users/Index.vue'));
    $animalPanel = file_get_contents(resource_path('js/pages/admin/animals/AnimalFormPanel.vue'));
    $verify = file_get_contents(resource_path('js/pages/admin/adoptions/Verify.vue'));
    $myAdoptions = file_get_contents(resource_path('js/pages/adopter/MyAdoptions.vue'));
    $catalogShow = file_get_contents(resource_path('js/pages/catalog/Show.vue'));

    expect($usersIndex)->toContain("role: 'staff'")
        ->and($usersIndex)->not->toContain('window.confirm')
        ->and($animalPanel)->toContain("_method: 'PUT'")
        ->and($animalPanel)->toContain("key.startsWith('photos.')")
        ->and($verify)->toContain('form.errors.status')
        ->and($myAdoptions)->toContain("application.status === 'approved'")
        ->and($myAdoptions)->not->toContain("application.status !== 'pending'")
        ->and($catalogShow)->not->toContain('weight_kg ?? 0');
});
