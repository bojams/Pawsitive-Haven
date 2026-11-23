<?php

use App\Models\AdoptionApplication;
use App\Models\Animal;
use App\Models\User;
use Illuminate\Support\Str;

test('domain records use UUID primary keys and references', function () {
    $user = User::factory()->create();
    $animal = Animal::factory()->create(['created_by' => $user->id]);
    $photo = $animal->photos()->create(['photo_url' => '/images/animals/test.jpg']);
    $note = $animal->medicalNotes()->create([
        'note_date' => '2026-11-24',
        'note' => 'Checkup notes.',
    ]);
    $application = AdoptionApplication::factory()->create([
        'animal_id' => $animal->id,
        'applicant_id' => $user->id,
    ]);

    foreach ([$user, $animal, $photo, $note, $application] as $model) {
        expect(Str::isUuid($model->id))->toBeTrue();
    }

    expect($animal->created_by)->toBe($user->id)
        ->and($application->animal_id)->toBe($animal->id)
        ->and($application->applicant_id)->toBe($user->id);
});
