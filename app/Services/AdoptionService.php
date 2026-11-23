<?php

namespace App\Services;

use App\Enums\AdoptionStatus;
use App\Enums\AnimalStatus;
use App\Models\AdoptionApplication;
use App\Models\Animal;
use App\Models\User;
use Illuminate\Support\Facades\DB;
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
        $animal = Animal::findOrFail($data['animal_id']);

        if (! $animal->isAvailable()) {
            throw ValidationException::withMessages([
                'animal' => 'Hewan ini sudah tidak tersedia untuk diadopsi.',
            ]);
        }

        $hasPending = $applicant->adoptionApplications()
            ->where('animal_id', $animal->id)
            ->where('status', AdoptionStatus::Pending)
            ->exists();

        if ($hasPending) {
            throw ValidationException::withMessages([
                'animal' => 'Anda sudah memiliki pengajuan yang menunggu verifikasi untuk hewan ini.',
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
    }

    /**
     * Verifikasi pengajuan (approve/reject). Saat disetujui, status hewan
     * otomatis menjadi adopted dan pengajuan pending lain untuk hewan
     * yang sama ikut ditolak.
     */
    public function review(AdoptionApplication $application, User $reviewer, AdoptionStatus $status, ?string $notes): AdoptionApplication
    {
        if (! $application->isPending()) {
            throw ValidationException::withMessages([
                'status' => 'Pengajuan ini sudah diverifikasi sebelumnya.',
            ]);
        }

        return DB::transaction(function () use ($application, $reviewer, $status, $notes) {
            $application->update([
                'status' => $status,
                'reviewed_by' => $reviewer->id,
                'review_notes' => $notes,
            ]);

            if ($status === AdoptionStatus::Approved) {
                $application->animal->update(['status' => AnimalStatus::Adopted]);

                AdoptionApplication::where('animal_id', $application->animal_id)
                    ->where('id', '!=', $application->id)
                    ->where('status', AdoptionStatus::Pending)
                    ->get()
                    ->each(fn (AdoptionApplication $other) => $other->update([
                        'status' => AdoptionStatus::Rejected,
                        'reviewed_by' => $reviewer->id,
                        'review_notes' => 'Hewan ini sudah diadopsi oleh pengaju lain.',
                    ]));
            }

            return $application;
        });
    }

    /**
     * Batalkan pengajuan milik sendiri yang masih pending.
     */
    public function cancel(AdoptionApplication $application, User $applicant): AdoptionApplication
    {
        if ($application->applicant_id !== $applicant->id || ! $application->isPending()) {
            abort(403, 'Pengajuan ini tidak dapat dibatalkan.');
        }

        $application->update(['status' => AdoptionStatus::Cancelled]);

        return $application;
    }
}
