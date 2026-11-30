<?php

use App\Enums\UserRole;
use App\Models\AdoptionApplication;
use App\Models\Animal;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('demo seeder creates usable accounts and can run twice', function () {
    $this->seed();

    $maya = User::where('email', 'maya.sari@pawsitivehaven.org')->firstOrFail();
    $clara = User::where('email', 'clara.wijaya@example.com')->firstOrFail();
    $barnaby = Animal::where('name', 'Barnaby')->firstOrFail();

    expect($maya->role)->toBe(UserRole::Admin)
        ->and($clara->role)->toBe(UserRole::Adopter)
        ->and(Hash::check('password', $maya->password))->toBeTrue()
        ->and($barnaby->photos)->toHaveCount(3)
        ->and($barnaby->medicalNotes)->toHaveCount(1);

    $counts = [
        'users' => User::count(),
        'animals' => Animal::count(),
        'applications' => AdoptionApplication::count(),
    ];

    $this->seed();

    expect(User::count())->toBe($counts['users'])
        ->and(Animal::count())->toBe($counts['animals'])
        ->and(AdoptionApplication::count())->toBe($counts['applications'])
        ->and(Animal::where('name', 'Barnaby')->firstOrFail()->photos)->toHaveCount(3);
});
