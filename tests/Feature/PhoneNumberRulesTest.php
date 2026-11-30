<?php

use App\Models\AdoptionApplication;
use App\Models\Animal;
use App\Models\User;

test('account phone with fourteen digits is rejected', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->patch(route('account.update'), [
        'phone' => str_repeat('1', 14),
    ])->assertSessionHasErrors('phone');
});

test('account phone containing letters is rejected', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->patch(route('account.update'), [
        'phone' => '08123abc4567',
    ])->assertSessionHasErrors('phone');
});

test('registration phone with an invalid type is rejected', function () {
    $this->post(route('register.store'), [
        'name' => 'Test User',
        'email' => 'phone-type@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'phone' => ['081234567890'],
    ])->assertSessionHasErrors('phone');
});

test('registration phone with fourteen digits is rejected', function () {
    $this->post(route('register.store'), [
        'name' => 'Test User',
        'email' => 'phone-rules@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'phone' => str_repeat('1', 14),
    ])->assertSessionHasErrors('phone');
});

test('registration phone containing letters is rejected', function () {
    $this->post(route('register.store'), [
        'name' => 'Test User',
        'email' => 'phone-letters@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'phone' => '08123abc4567',
    ])->assertSessionHasErrors('phone');
});

test('account phone is stored as digits when formatting is supplied', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->patch(route('account.update'), [
        'phone' => '+62 812-3456-7890',
    ])->assertSessionHasNoErrors();

    expect($user->fresh()->phone)->toBe('6281234567890');
});

test('empty account phone is cleared', function () {
    $user = User::factory()->create(['phone' => '6281234567890']);

    $this->actingAs($user)->patch(route('account.update'), [
        'phone' => '',
    ])->assertSessionHasNoErrors();

    expect($user->fresh()->phone)->toBeNull();
});

test('registration phone is stored without formatting', function () {
    $this->post(route('register.store'), [
        'name' => 'Test User',
        'email' => 'phone-format@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'phone' => '+62 812-3456-7890',
    ])->assertSessionHasNoErrors();

    expect(User::where('email', 'phone-format@example.com')->firstOrFail()->phone)
        ->toBe('6281234567890');
});

test('adoption phone accepts a country code other than Indonesia', function () {
    $adopter = User::factory()->create();
    $animal = Animal::factory()->create();

    $this->actingAs($adopter)->post(route('adoptions.store'), [
        'animal_id' => $animal->id,
        'reason' => 'Ingin mengadopsi.',
        'living_condition' => 'Rumah berpagar.',
        'contact_phone' => '14155552671',
    ])->assertRedirect(route('adoptions.index'));

    expect(AdoptionApplication::firstOrFail()->contact_phone)->toBe('14155552671');
});

test('adoption phone with fourteen digits is rejected', function () {
    $adopter = User::factory()->create();
    $animal = Animal::factory()->create();

    $this->actingAs($adopter)->post(route('adoptions.store'), [
        'animal_id' => $animal->id,
        'reason' => 'Ingin mengadopsi.',
        'living_condition' => 'Rumah berpagar.',
        'contact_phone' => '08123456789012',
    ])->assertSessionHasErrors('contact_phone');
});
