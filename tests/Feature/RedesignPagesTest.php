<?php

use App\Enums\AdoptionStatus;
use App\Enums\UserRole;
use App\Models\AdoptionApplication;
use App\Models\Animal;
use App\Models\AnimalMedicalNote;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('guests can open the about page', function () {
    $this->get(route('about'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('About'));
});

test('adopter can open the standalone application form', function () {
    $adopter = User::factory()->create();
    $animal = Animal::factory()->create();

    $this->actingAs($adopter)->get(route('adoptions.create', $animal))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('adopter/Apply')
            ->where('animal.id', $animal->id));
});

test('application form redirects when the animal is no longer available', function () {
    $adopter = User::factory()->create();
    $animal = Animal::factory()->adopted()->create();

    $this->actingAs($adopter)->get(route('adoptions.create', $animal))
        ->assertRedirect(route('catalog.show', $animal))
        ->assertSessionHas('error');
});

test('staff can browse adoption applications with the pending count', function () {
    $staff = User::factory()->staff()->create();
    AdoptionApplication::factory()->count(2)->create();
    AdoptionApplication::factory()->approved()->create();

    $this->actingAs($staff)->get(route('admin.adoptions.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/adoptions/Index')
            ->has('applications.data', 3)
            ->where('pendingCount', 2)
            ->has('statusOptions')
            ->has('speciesOptions'));
});

test('staff can open a verification page for an application', function () {
    $staff = User::factory()->staff()->create();
    $application = AdoptionApplication::factory()->create();

    $this->actingAs($staff)->get(route('admin.adoptions.show', $application))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/adoptions/Verify')
            ->where('application.id', $application->id)
            ->where('application.status', AdoptionStatus::Pending->value));
});

test('admin can manage users while staff cannot', function () {
    $admin = User::factory()->admin()->create();
    User::factory()->count(2)->create();

    $this->actingAs($admin)->get(route('admin.users.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/users/Index')
            ->has('users.data', 3)
            ->has('roleOptions'));

    $staff = User::factory()->staff()->create();
    $this->actingAs($staff)->get(route('admin.users.index'))->assertForbidden();
});

test('admin can update a user role but cannot resend an invitation to an active account', function () {
    $admin = User::factory()->admin()->create();
    $user = User::factory()->create(['account_status' => 'pending']);

    $this->actingAs($admin)->patch(route('admin.users.update', $user), [
        'role' => 'staff',
        'account_status' => 'active',
    ])->assertSessionHas('success');

    expect($user->fresh()->role)->toBe(UserRole::Staff)
        ->and($user->fresh()->account_status)->toBe('active');

    $this->post(route('admin.users.resend', $user))
        ->assertSessionHas('error');
});

test('animal registry create route reuses the index props', function () {
    $staff = User::factory()->staff()->create();
    Animal::factory()->create();

    $this->actingAs($staff)->get(route('admin.animals.create'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/animals/Index')
            ->where('editingAnimal', null)
            ->has('animals.data.0.pending_applications_count')
            ->has('options.genders')
            ->has('statusOptions'));
});

test('animal registry edit route keeps the index filters and counts', function () {
    $staff = User::factory()->staff()->create();
    $animal = Animal::factory()->create(['name' => 'Zebra']);
    Animal::factory()->create(['name' => 'Mochi']);

    $this->actingAs($staff)->get(route('admin.animals.edit', $animal).'?search=Zebra')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/animals/Index')
            ->where('editingAnimal.id', $animal->id)
            ->where('animals.total', 1)
            ->has('animals.data.0.pending_applications_count'));
});

test('animal registry exposes the selected animal to the edit dialog', function () {
    $staff = User::factory()->staff()->create();
    $animal = Animal::factory()->create();
    AnimalMedicalNote::factory()->create(['animal_id' => $animal->id]);

    $this->actingAs($staff)->get(route('admin.animals.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/animals/Index')
            ->where('editingAnimal', null)
            ->has('options.genders')
            ->has('options.sizes')
            ->has('statusOptions'));

    $this->actingAs($staff)->get(route('admin.animals.edit', $animal))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/animals/Index')
            ->where('editingAnimal.id', $animal->id)
            ->has('editingAnimal.photos')
            ->has('editingAnimal.medical_notes.0.note'));
});

test('auth screens expose the redesigned sign in and registration forms', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('auth/Login')
            ->where('canResetPassword', true)
            ->where('status', null));

    $this->get(route('register'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('auth/Register')
            ->has('passwordRules'));
});

test('catalog defaults to all statuses and exposes the design filter options', function () {
    Animal::factory()->count(4)->create();
    Animal::factory()->adopted()->create();

    $this->get(route('catalog.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->has('animals.data', 5)
            ->missing('filters.status')
            ->has('options.statuses')
            ->has('options.genders')
            ->has('options.sizes'));
});

test('review notes are visible on every application surface', function () {
    $staff = User::factory()->staff()->create();
    $adopter = User::factory()->create();
    $application = AdoptionApplication::factory()->approved()->create([
        'applicant_id' => $adopter->id,
        'reviewed_by' => $staff->id,
        'review_notes' => 'Home check passed; ready for meet-and-greet.',
    ]);

    $this->actingAs($staff)->get(route('admin.adoptions.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('applications.data.0.review_notes', 'Home check passed; ready for meet-and-greet.')
            ->where('applications.data.0.reviewer.name', $staff->name));

    $this->actingAs($adopter)->get(route('adoptions.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('applications.data.0.review_notes', 'Home check passed; ready for meet-and-greet.')
            ->where('applications.data.0.reviewer.name', $staff->name));

    $this->actingAs($adopter)->get(route('catalog.show', $application->animal_id))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->where('userApplication.status', AdoptionStatus::Approved->value)
            ->where('userApplication.review_notes', 'Home check passed; ready for meet-and-greet.')
            ->where('userApplication.reviewer.name', $staff->name));
});
