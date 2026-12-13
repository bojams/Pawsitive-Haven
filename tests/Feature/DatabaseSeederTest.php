<?php

use App\Enums\AdoptionStatus;
use App\Enums\AnimalStatus;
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
    $luna = Animal::where('name', 'Luna')->firstOrFail();
    $mochi = Animal::where('name', 'Mochi')->firstOrFail();

    expect($maya->role)->toBe(UserRole::Admin)
        ->and($clara->role)->toBe(UserRole::Adopter)
        ->and($clara->phone)->toMatch('/^[0-9]{1,13}$/')
        ->and(Hash::check('password', $maya->password))->toBeTrue()
        ->and($barnaby->photos)->toHaveCount(3)
        ->and($barnaby->medicalNotes)->toHaveCount(1)
        ->and($luna->status)->toBe(AnimalStatus::Adopted)
        ->and($mochi->status)->toBe(AnimalStatus::Adopted)
        ->and($luna->adoptionApplications()->where('status', AdoptionStatus::Approved)->count())->toBe(1);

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
