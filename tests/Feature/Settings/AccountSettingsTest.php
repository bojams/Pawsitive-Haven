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
