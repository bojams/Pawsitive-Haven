<?php

use App\Models\AdoptionApplication;
use App\Models\Animal;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('guests cannot access the admin dashboard', function () {
    $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
});

test('adopters cannot access the admin dashboard', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('admin.dashboard'))
        ->assertForbidden();
});

test('dashboard summary counts are correct', function () {
    $staff = User::factory()->staff()->create();

    $available = Animal::factory()->count(3)->create();
    Animal::factory()->adopted()->create();
    AdoptionApplication::factory()->count(2)->create(['animal_id' => $available->first()->id]);
    AdoptionApplication::factory()->approved()->create(['animal_id' => $available->last()->id]);

    $this->actingAs($staff)->get(route('admin.dashboard'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/Dashboard')
            ->where('stats.total_animals', 4)
            ->where('stats.available_animals', 3)
            ->where('stats.adopted_animals', 1)
            ->where('stats.pending_applications', 2)
            ->where('stats.adoptions_this_month', 1));
});
