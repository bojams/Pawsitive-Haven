<?php

namespace App\Services;

use App\Enums\AdoptionStatus;
use App\Enums\AnimalStatus;
use App\Models\AdoptionApplication;
use App\Models\Animal;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AdoptionService
{
    /**
     * Ajukan adopsi. Menolak hewan yang tidak tersedia dan
     * duplikasi pengajuan pending oleh pengguna yang sama (FR-007).
     *
     * @param  array<string, mixed>  $data
     */
    public function submit(User $applicant, array $data): AdoptionApplication
    {
        $animalId = $data['animal_id'];

        if (! is_string($animalId) || ! Str::isUuid($animalId)) {
            throw ValidationException::withMessages([
                'animal' => 'Invalid companion selected.',
            ]);
        }

        $animal = Animal::findOrFail($animalId);

        if (! $animal->isAvailable()) {
            throw ValidationException::withMessages([
                'animal' => 'This companion is no longer available for adoption.',
            ]);
        }

        return DB::transaction(function () use ($applicant, $animal, $data) {
            $animal = Animal::whereKey($animal->id)->lockForUpdate()->firstOrFail();

            if (! $animal->isAvailable()) {
                throw ValidationException::withMessages([
                    'animal' => 'This companion is no longer available for adoption.',
                ]);
            }

            $hasPending = $applicant->adoptionApplications()
                ->where('animal_id', $animal->id)
                ->where('status', AdoptionStatus::Pending)
                ->exists();

            if ($hasPending) {
                throw ValidationException::withMessages([
                    'animal' => 'You already have a pending application for this companion.',
                ]);
            }

            $activeCount = $applicant->adoptionApplications()
                ->whereIn('status', [AdoptionStatus::Pending, AdoptionStatus::Approved])
                ->count();

            if ($activeCount >= 3) {
                throw ValidationException::withMessages([
                    'animal' => 'You have reached the maximum of 3 active adoption applications. Cancel or wait for a review before applying again.',
                ]);
            }

            return $applicant->adoptionApplications()->create([
                'animal_id' => $animal->id,
                'reason' => $data['reason'],
                'living_condition' => $data['living_condition'],
                'experience' => $data['experience'] ?? null,
                'contact_phone' => $data['contact_phone'],
                'status' => AdoptionStatus::Pending,
            ]);
        });
    }

    /**
     * Verifikasi pengajuan (approve/reject). Saat disetujui, status hewan
     * otomatis menjadi adopted dan pengajuan pending lain untuk hewan
     * yang sama ikut ditolak.
     */
    public function review(AdoptionApplication $application, User $reviewer, AdoptionStatus $status, ?string $notes): AdoptionApplication
    {
        return DB::transaction(function () use ($application, $reviewer, $status, $notes) {
            $animal = Animal::whereKey($application->animal_id)->lockForUpdate()->firstOrFail();
            $lockedApplication = AdoptionApplication::whereKey($application->id)->lockForUpdate()->firstOrFail();

            if (! $lockedApplication->isPending()) {
                throw ValidationException::withMessages([
                    'status' => 'This application has already been reviewed.',
                ]);
            }

            if ($status === AdoptionStatus::Approved && ! $animal->isAvailable()) {
                throw ValidationException::withMessages([
                    'status' => 'This companion is no longer available for adoption.',
                ]);
            }

            $lockedApplication->update([
                'status' => $status,
                'reviewed_by' => $reviewer->id,
                'review_notes' => $notes,
            ]);

            if ($status === AdoptionStatus::Approved) {
                $animal->update(['status' => AnimalStatus::Adopted]);

                AdoptionApplication::where('animal_id', $animal->id)
                    ->where('id', '!=', $lockedApplication->id)
                    ->where('status', AdoptionStatus::Pending)
                    ->update([
                        'status' => AdoptionStatus::Rejected,
                        'reviewed_by' => $reviewer->id,
                        'review_notes' => 'This companion has been adopted by another applicant.',
                    ]);
            }

            return $lockedApplication;
        });
    }

    /**
     * Batalkan pengajuan milik sendiri yang masih pending.
     */
    public function cancel(AdoptionApplication $application, User $applicant): AdoptionApplication
    {
        return DB::transaction(function () use ($application, $applicant) {
            $lockedApplication = AdoptionApplication::whereKey($application->id)->lockForUpdate()->firstOrFail();

            if ($lockedApplication->applicant_id !== $applicant->id || ! $lockedApplication->isPending()) {
                abort(403, 'This application cannot be cancelled.');
            }

            $lockedApplication->update(['status' => AdoptionStatus::Cancelled]);

            return $lockedApplication;
        });
    }
}
