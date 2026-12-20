<?php

use App\Enums\AdoptionStatus;
use App\Enums\AnimalStatus;
use App\Models\AdoptionApplication;
use App\Models\Animal;
use App\Models\User;

test('adopter can submit an adoption application', function () {
    $adopter = User::factory()->create();
    $animal = Animal::factory()->create();

    $this->actingAs($adopter)->post(route('adoptions.store'), [
        'animal_id' => $animal->id,
        'reason' => 'Ingin mengadopsi.',
        'living_condition' => 'Rumah berpagar.',
        'contact_phone' => '081234567890',
    ])->assertRedirect(route('adoptions.index'));

    $this->assertDatabaseHas('adoption_applications', [
        'animal_id' => $animal->id,
        'applicant_id' => $adopter->id,
        'status' => 'pending',
    ]);
});

test('adopter phone number is normalised before saving', function () {
    $adopter = User::factory()->create();
    $animal = Animal::factory()->create();

    $this->actingAs($adopter)->post(route('adoptions.store'), [
        'animal_id' => $animal->id,
        'reason' => 'Ingin mengadopsi.',
        'living_condition' => 'Rumah berpagar.',
        'contact_phone' => '+62 812-3456-7890',
    ])->assertRedirect(route('adoptions.index'));

    expect(AdoptionApplication::firstOrFail()->contact_phone)->toBe('6281234567890');
});

test('invalid phone numbers are rejected', function () {
    $adopter = User::factory()->create();
    $animal = Animal::factory()->create();

    $this->actingAs($adopter)->post(route('adoptions.store'), [
        'animal_id' => $animal->id,
        'reason' => 'Ingin mengadopsi.',
        'living_condition' => 'Rumah berpagar.',
        'contact_phone' => '08123abc4567',
    ])->assertSessionHasErrors('contact_phone');

    expect(AdoptionApplication::count())->toBe(0);
});

test('duplicate pending application is prevented', function () {
    $adopter = User::factory()->create();
    $application = AdoptionApplication::factory()->create(['applicant_id' => $adopter->id]);

    $this->actingAs($adopter)->post(route('adoptions.store'), [
        'animal_id' => $application->animal_id,
        'reason' => 'Lagi.',
        'living_condition' => 'Rumah.',
        'contact_phone' => '081234567890',
    ])->assertSessionHasErrors('animal');

    expect(AdoptionApplication::count())->toBe(1);
});

test('adopter is limited to 3 active applications', function () {
    $adopter = User::factory()->create();

    for ($i = 0; $i < 3; $i++) {
        $animal = Animal::factory()->create();
        AdoptionApplication::factory()->create([
            'applicant_id' => $adopter->id,
            'animal_id' => $animal->id,
            'status' => AdoptionStatus::Pending,
        ]);
    }

    $extraAnimal = Animal::factory()->create();

    $this->actingAs($adopter)->post(route('adoptions.store'), [
        'animal_id' => $extraAnimal->id,
        'reason' => 'Ingin mengadopsi.',
        'living_condition' => 'Rumah berpagar.',
        'contact_phone' => '081234567890',
    ])->assertSessionHasErrors('animal');

    expect(AdoptionApplication::where('applicant_id', $adopter->id)->count())->toBe(3);
});

test('adopter with 3 approved applications can still apply for another animal', function () {
    $adopter = User::factory()->create();

    for ($i = 0; $i < 3; $i++) {
        $animal = Animal::factory()->adopted()->create();
        AdoptionApplication::factory()->approved()->create([
            'applicant_id' => $adopter->id,
            'animal_id' => $animal->id,
        ]);
    }

    $availableAnimal = Animal::factory()->create();

    $this->actingAs($adopter)->post(route('adoptions.store'), [
        'animal_id' => $availableAnimal->id,
        'reason' => 'Ingin mengadopsi lagi.',
        'living_condition' => 'Rumah berpagar.',
        'contact_phone' => '081234567890',
    ])->assertRedirect(route('adoptions.index'));

    expect(AdoptionApplication::where('applicant_id', $adopter->id)->count())->toBe(4);
});

test('unavailable animal cannot be applied for', function () {
    $adopter = User::factory()->create();
    $animal = Animal::factory()->adopted()->create();

    $this->actingAs($adopter)->post(route('adoptions.store'), [
        'animal_id' => $animal->id,
        'reason' => 'Ingin.',
        'living_condition' => 'Rumah.',
        'contact_phone' => '081234567890',
    ])->assertSessionHasErrors('animal');
});

test('staff cannot submit adoption applications', function () {
    $staff = User::factory()->staff()->create();
    $animal = Animal::factory()->create();

    $this->actingAs($staff)->post(route('adoptions.store'), [
        'animal_id' => $animal->id,
    ])->assertForbidden();
});

test('approving an application marks the animal adopted and rejects other pending applications', function () {
    $staff = User::factory()->staff()->create();
    $winner = AdoptionApplication::factory()->create();
    $loser = AdoptionApplication::factory()->create(['animal_id' => $winner->animal_id]);

    $this->actingAs($staff)->patch(route('admin.adoptions.review', $winner), [
        'status' => 'approved',
        'review_notes' => 'Memenuhi kriteria.',
    ])->assertRedirect();

    expect($winner->fresh()->status)->toBe(AdoptionStatus::Approved)
        ->and($winner->fresh()->reviewed_by)->toBe($staff->id)
        ->and($winner->animal->fresh()->status)->toBe(AnimalStatus::Adopted)
        ->and($loser->fresh()->status)->toBe(AdoptionStatus::Rejected);
});

test('rejecting an application keeps the animal available', function () {
    $staff = User::factory()->staff()->create();
    $application = AdoptionApplication::factory()->create();

    $this->actingAs($staff)->patch(route('admin.adoptions.review', $application), [
        'status' => 'rejected',
        'review_notes' => 'Belum memenuhi kriteria.',
    ])->assertRedirect();

    expect($application->fresh()->status)->toBe(AdoptionStatus::Rejected)
        ->and($application->animal->fresh()->status)->toBe(AnimalStatus::Available);
});

test('already reviewed application cannot be reviewed again', function () {
    $staff = User::factory()->staff()->create();
    $application = AdoptionApplication::factory()->approved()->create();

    $this->actingAs($staff)->patch(route('admin.adoptions.review', $application), [
        'status' => 'rejected',
    ])->assertSessionHasErrors('status');
});

test('approving an application fails when the animal is no longer available', function () {
    $staff = User::factory()->staff()->create();
    $animal = Animal::factory()->adopted()->create();
    $application = AdoptionApplication::factory()->create([
        'animal_id' => $animal->id,
        'status' => AdoptionStatus::Pending,
    ]);

    $this->actingAs($staff)->patch(route('admin.adoptions.review', $application), [
        'status' => 'approved',
    ])->assertSessionHasErrors('status');

    expect($application->fresh()->status)->toBe(AdoptionStatus::Pending);
});

test('adopters cannot review applications', function () {
    $adopter = User::factory()->create();
    $application = AdoptionApplication::factory()->create();

    $this->actingAs($adopter)->patch(route('admin.adoptions.review', $application), [
        'status' => 'approved',
    ])->assertForbidden();
});

test('adopter can cancel their own pending application', function () {
    $adopter = User::factory()->create();
    $application = AdoptionApplication::factory()->create(['applicant_id' => $adopter->id]);

    $this->actingAs($adopter)
        ->patch(route('adoptions.cancel', $application))
        ->assertRedirect();

    expect($application->fresh()->status)->toBe(AdoptionStatus::Cancelled);
});

test('adopter cannot cancel someone elses application', function () {
    $adopter = User::factory()->create();
    $application = AdoptionApplication::factory()->create();

    $this->actingAs($adopter)
        ->patch(route('adoptions.cancel', $application))
        ->assertForbidden();
});

test('adopter only sees their own applications', function () {
    $adopter = User::factory()->create();
    AdoptionApplication::factory()->count(2)->create(['applicant_id' => $adopter->id]);
    AdoptionApplication::factory()->create();

    $this->actingAs($adopter)->get(route('adoptions.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->has('applications.data', 2));
});
