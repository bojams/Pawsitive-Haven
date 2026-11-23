<?php

namespace Database\Seeders;

use App\Enums\AdoptionStatus;
use App\Enums\AnimalStatus;
use App\Models\AdoptionApplication;
use App\Models\Animal;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Akun demo (password semuanya: "password"):
     * - admin@pawsitive.test   (admin)
     * - staff@pawsitive.test   (staff)
     * - adopter@pawsitive.test (adopter)
     */
    public function run(): void
    {
        $admin = User::factory()->admin()->create([
            'name' => 'Admin Shelter',
            'email' => 'admin@pawsitive.test',
        ]);

        $staff = User::factory()->staff()->create([
            'name' => 'Staff Shelter',
            'email' => 'staff@pawsitive.test',
        ]);

        $adopter = User::factory()->create([
            'name' => 'Dewi Adopter',
            'email' => 'adopter@pawsitive.test',
            'phone' => '081234567890',
            'address' => 'Jl. Melati No. 10, Denpasar',
        ]);

        $animals = [
            ['name' => 'Milo', 'species' => 'Kucing', 'breed' => 'Domestik', 'gender' => 'male', 'age_months' => 8, 'size' => 'small', 'photo' => '/images/animals/cat-1.svg', 'vaccinated' => true, 'sterilized' => false, 'health_status' => 'Sehat'],
            ['name' => 'Luna', 'species' => 'Kucing', 'breed' => 'Persia', 'gender' => 'female', 'age_months' => 24, 'size' => 'small', 'photo' => '/images/animals/cat-2.svg', 'vaccinated' => true, 'sterilized' => true, 'health_status' => 'Sehat'],
            ['name' => 'Oyen', 'species' => 'Kucing', 'breed' => 'Domestik', 'gender' => 'male', 'age_months' => 14, 'size' => 'medium', 'photo' => '/images/animals/cat-3.svg', 'vaccinated' => false, 'sterilized' => false, 'health_status' => 'Dalam perawatan'],
            ['name' => 'Buddy', 'species' => 'Anjing', 'breed' => 'Golden Retriever', 'gender' => 'male', 'age_months' => 30, 'size' => 'large', 'photo' => '/images/animals/dog-1.svg', 'vaccinated' => true, 'sterilized' => true, 'health_status' => 'Sehat'],
            ['name' => 'Bella', 'species' => 'Anjing', 'breed' => 'Poodle', 'gender' => 'female', 'age_months' => 10, 'size' => 'small', 'photo' => '/images/animals/dog-2.svg', 'vaccinated' => true, 'sterilized' => false, 'health_status' => 'Sehat'],
            ['name' => 'Rocky', 'species' => 'Anjing', 'breed' => 'Domestik', 'gender' => 'male', 'age_months' => 48, 'size' => 'medium', 'photo' => '/images/animals/dog-3.svg', 'vaccinated' => true, 'sterilized' => true, 'health_status' => 'Pemulihan'],
            ['name' => 'Coco', 'species' => 'Kelinci', 'breed' => 'Rex', 'gender' => 'female', 'age_months' => 6, 'size' => 'small', 'photo' => '/images/animals/rabbit-1.svg', 'vaccinated' => false, 'sterilized' => false, 'health_status' => 'Sehat'],
            ['name' => 'Snowy', 'species' => 'Kelinci', 'breed' => 'Anggora', 'gender' => 'male', 'age_months' => 12, 'size' => 'small', 'photo' => '/images/animals/rabbit-2.svg', 'vaccinated' => true, 'sterilized' => false, 'health_status' => 'Sehat'],
        ];

        foreach ($animals as $data) {
            $animal = Animal::factory()->create([
                ...collect($data)->except('photo')->all(),
                'description' => "{$data['name']} adalah {$data['species']} rescue yang ramah dan siap menemukan rumah baru.",
                'shelter_location' => 'Shelter Pawsitive Haven, Denpasar',
                'created_by' => $staff->id,
            ]);

            $animal->photos()->create(['photo_url' => $data['photo']]);

            $animal->medicalNotes()->createMany([
                ['note_date' => now()->subMonths(2)->toDateString(), 'note' => 'Pemeriksaan awal saat rescue, kondisi umum baik.'],
                ['note_date' => now()->subMonth()->toDateString(), 'note' => 'Pemberian obat cacing dan vitamin.'],
            ]);
        }

        // Contoh riwayat: satu hewan sudah diadopsi, satu pengajuan pending.
        $rocky = Animal::where('name', 'Rocky')->first();
        $rocky->update(['status' => AnimalStatus::Adopted]);

        AdoptionApplication::create([
            'animal_id' => $rocky->id,
            'applicant_id' => $adopter->id,
            'reason' => 'Ingin memberikan rumah yang layak untuk Rocky.',
            'living_condition' => 'Rumah dengan halaman berpagar.',
            'experience' => 'Pernah merawat anjing selama 5 tahun.',
            'contact_phone' => $adopter->phone,
            'status' => AdoptionStatus::Approved,
            'reviewed_by' => $admin->id,
            'review_notes' => 'Calon adopter memenuhi semua kriteria.',
        ]);

        AdoptionApplication::create([
            'animal_id' => Animal::where('name', 'Milo')->first()->id,
            'applicant_id' => $adopter->id,
            'reason' => 'Milo sangat cocok dengan keluarga kami.',
            'living_condition' => 'Apartemen yang mengizinkan hewan peliharaan.',
            'experience' => 'Pertama kali mengadopsi, tetapi sudah riset perawatan kucing.',
            'contact_phone' => $adopter->phone,
            'status' => AdoptionStatus::Pending,
        ]);
    }
}
