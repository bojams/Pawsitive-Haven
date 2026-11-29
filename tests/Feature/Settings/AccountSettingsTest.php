<?php

use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('account settings page shows the current account summary', function () {
    $user = User::factory()->create([
        'role' => 'staff',
        'account_status' => 'pending',
        'phone' => '081234567890',
        'address' => 'Jl. Melati No. 5',
    ]);

    $this->actingAs($user)->get(route('account.edit'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('settings/Account')
            ->where('auth.user.role', 'staff')
            ->where('auth.user.account_status', 'pending')
            ->where('auth.user.phone', '081234567890')
            ->where('auth.user.address', 'Jl. Melati No. 5'));
});

test('account settings page renders for a user with empty contact details', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('account.edit'))
        ->assertOk();
});

test('guests are redirected from account settings to login', function () {
    $this->get(route('account.edit'))->assertRedirect(route('login'));
});

test('user can save phone and address', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->patch(route('account.update'), [
        'phone' => '081234567890',
        'address' => 'Jl. Melati No. 5',
    ])->assertSessionHasNoErrors();

    expect($user->fresh()->phone)->toBe('081234567890')
        ->and($user->fresh()->address)->toBe('Jl. Melati No. 5');
});

test('account update ignores role and account status', function () {
    $user = User::factory()->create(['role' => 'adopter', 'account_status' => 'active']);

    $this->actingAs($user)->patch(route('account.update'), [
        'phone' => '081234567890',
        'role' => 'admin',
        'account_status' => 'pending',
    ])->assertSessionHasNoErrors();

    expect($user->fresh()->role->value)->toBe('adopter')
        ->and($user->fresh()->account_status)->toBe('active');
});

test('phone longer than twenty characters is rejected', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->patch(route('account.update'), [
        'phone' => str_repeat('1', 21),
    ])->assertSessionHasErrors('phone');
});

test('address longer than one thousand characters is rejected', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->patch(route('account.update'), [
        'address' => str_repeat('a', 1001),
    ])->assertSessionHasErrors('address');
});

test('empty phone and address are stored as null', function () {
    $user = User::factory()->create([
        'phone' => '081234567890',
        'address' => 'Jl. Melati No. 5',
    ]);

    $this->actingAs($user)->patch(route('account.update'), [
        'phone' => '',
        'address' => '',
    ])->assertSessionHasNoErrors();

    expect($user->fresh()->phone)->toBeNull()
        ->and($user->fresh()->address)->toBeNull();
});

test('account settings page component and menu item are present', function () {
    expect(file_exists(resource_path('js/pages/settings/Account.vue')))->toBeTrue()
        ->and(file_get_contents(resource_path('js/layouts/settings/Layout.vue')))->toContain("title: 'Account'")
        ->and(route('account.edit'))->toEndWith('/settings/account')
        ->and(route('account.update'))->toEndWith('/settings/account');
});

test('account settings tests do not depend on generated frontend artifacts', function () {
    expect(file_get_contents(__FILE__))->not->toContain('js/'.'actions/')
        ->and(file_get_contents(__FILE__))->not->toContain('js/'.'routes/');
});
