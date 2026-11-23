<?php

namespace Database\Seeders;

use App\Enums\AdoptionStatus;
use App\Models\AdoptionApplication;
use App\Models\Animal;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Akun demo (password semuanya: "password"):
     * - maya.sari@pawsitivehaven.org  (admin)
     * - andi.p@pawsitivehaven.org     (staff)
     * - clara.wijaya@example.com      (adopter)
     */
    public function run(): void
    {
        $maya = User::factory()->admin()->create([
            'name' => 'Dr. Maya Sari',
            'email' => 'maya.sari@pawsitivehaven.org',
            'phone' => '+62 21 719 4820',
            'created_at' => Carbon::parse('2025-01-14 09:00'),
        ]);

        $andi = User::factory()->staff()->create([
            'name' => 'Andi Pratama',
            'email' => 'andi.p@pawsitivehaven.org',
            'created_at' => Carbon::parse('2025-03-08 09:00'),
        ]);

        $clara = User::factory()->create([
            'name' => 'Clara Wijaya',
            'email' => 'clara.wijaya@example.com',
            'phone' => '+62 812 3456 7890',
            'address' => 'Jl. Kemang Utara No. 12, South Jakarta',
            'created_at' => Carbon::parse('2026-11-10 10:00'),
        ]);

        User::factory()->staff()->create([
            'name' => 'Bima Lestari',
            'email' => 'bima.l@pawsitivehaven.org',
            'account_status' => 'pending',
            'created_at' => Carbon::parse('2026-11-21 08:30'),
        ]);

        $raka = User::factory()->create([
            'name' => 'Raka Pratama',
            'email' => 'raka.pratama@example.com',
            'phone' => '+62 813 9876 5432',
            'created_at' => Carbon::parse('2026-11-12 10:00'),
        ]);

        $nadia = User::factory()->create([
            'name' => 'Nadia Kusuma',
            'email' => 'nadia.kusuma@example.com',
            'phone' => '+62 811 2233 4455',
            'created_at' => Carbon::parse('2026-11-13 10:00'),
        ]);

        $sinta = User::factory()->create([
            'name' => 'Sinta Dewi',
            'email' => 'sinta.dewi@example.com',
            'phone' => '+62 817 6543 2109',
            'created_at' => Carbon::parse('2026-11-15 10:00'),
        ]);

        $daniel = User::factory()->create([
            'name' => 'Daniel Santoso',
            'email' => 'daniel.santoso@example.com',
            'phone' => '+62 819 8877 6655',
            'created_at' => Carbon::parse('2026-11-16 10:00'),
        ]);

        $animals = [
            [
                'name' => 'Barnaby', 'registry_code' => 'PH-1042', 'species' => 'Dog', 'breed' => 'Golden Retriever Mix',
                'gender' => 'male', 'age_months' => 24, 'size' => 'medium', 'weight_kg' => 18,
                'health_status' => 'Complete (Rabies & DHPP)',
                'description' => 'Barnaby is a gentle, affectionate companion who loves morning walks and greets every visitor with a soft wagging tail. He walks calmly on a leash and gets along well with children and other dogs.',
                'photos' => ['barnaby.jpg', 'barnaby-2.jpg', 'barnaby-3.jpg'],
                'arrived' => '2026-11-19',
                'note' => 'Cleared by Dr. Maya Sari on Nov 12, 2026. Healthy coat, microchipped, no dietary restrictions.',
                'note_date' => '2026-11-12',
            ],
            [
                'name' => 'Mochi', 'registry_code' => 'PH-1043', 'species' => 'Cat', 'breed' => 'Domestic Shorthair Tabby',
                'gender' => 'female', 'age_months' => 12, 'size' => 'small', 'weight_kg' => 3.5,
                'health_status' => 'Complete (FVRCP & Rabies)',
                'description' => 'Mochi is a curious tabby who enjoys sunny windowsills and gentle chin scratches. She warms up quickly to new people and loves interactive feather toys.',
                'photos' => ['mochi.jpg'],
                'arrived' => '2026-11-17',
                'note' => 'Cleared by Dr. Maya Sari on Nov 10, 2026. Bright eyes, healthy weight, litter trained.',
                'note_date' => '2026-11-10',
            ],
            [
                'name' => 'Pippin', 'registry_code' => 'PH-1044', 'species' => 'Dog', 'breed' => 'Beagle Terrier Mix',
                'gender' => 'male', 'age_months' => 8, 'size' => 'small', 'weight_kg' => 6,
                'health_status' => 'Complete (Rabies & DHPP)',
                'description' => 'Pippin is a cheerful young pup with a playful bounce and a nose for adventure. He is crate trained, learning basic commands, and adores belly rubs.',
                'photos' => ['pippin.jpg'],
                'arrived' => '2026-11-15',
                'note' => 'Cleared by Dr. Maya Sari on Nov 08, 2026. Puppy booster series complete, dewormed.',
                'note_date' => '2026-11-08',
            ],
            [
                'name' => 'Luna', 'registry_code' => 'PH-1045', 'species' => 'Cat', 'breed' => 'Tuxedo Shorthair',
                'gender' => 'female', 'age_months' => 36, 'size' => 'small', 'weight_kg' => 4,
                'health_status' => 'Complete (FVRCP & Rabies)',
                'description' => 'Luna is a calm tuxedo lady who prefers quiet company and soft blankets. She is affectionate once she trusts you and gets along with respectful children.',
                'photos' => ['luna.jpg'],
                'arrived' => '2026-11-13',
                'note' => 'Cleared by Dr. Maya Sari on Nov 06, 2026. Dental check complete, microchipped.',
                'note_date' => '2026-11-06',
            ],
            [
                'name' => 'Koda', 'registry_code' => 'PH-1046', 'species' => 'Dog', 'breed' => 'Australian Shepherd Mix',
                'gender' => 'male', 'age_months' => 48, 'size' => 'large', 'weight_kg' => 28,
                'health_status' => 'Complete (Rabies & DHPP)',
                'description' => 'Koda is a loyal, intelligent shepherd mix who thrives with room to roam. He knows sit, stay, and shake, and needs an active family with a fenced yard.',
                'photos' => ['koda.jpg'],
                'arrived' => '2026-11-11',
                'note' => 'Cleared by Dr. Maya Sari on Nov 04, 2026. Hip check normal, high energy, needs daily exercise.',
                'note_date' => '2026-11-04',
            ],
            [
                'name' => 'Oliver', 'registry_code' => 'PH-1047', 'species' => 'Cat', 'breed' => 'Ginger Marmalade',
                'gender' => 'male', 'age_months' => 24, 'size' => 'medium', 'weight_kg' => 5,
                'health_status' => 'Complete (FVRCP & Rabies)',
                'description' => 'Oliver is an affectionate ginger gentleman who follows his people from room to room. He enjoys lap naps, chirps at birds, and settles in quickly.',
                'photos' => ['oliver.jpg'],
                'arrived' => '2026-11-09',
                'note' => 'Cleared by Dr. Maya Sari on Nov 02, 2026. Healthy coat, neutered, microchipped.',
                'note_date' => '2026-11-02',
            ],
        ];

        $byName = [];

        foreach ($animals as $data) {
            $animal = Animal::factory()->create([
                ...collect($data)->except(['photos', 'arrived', 'note', 'note_date'])->all(),
                'vaccinated' => true,
                'sterilized' => true,
                'microchipped' => true,
                'shelter_location' => 'Pawsitive Haven South Jakarta Sanctuary',
                'created_by' => $maya->id,
                'created_at' => Carbon::parse($data['arrived'].' 09:00'),
            ]);

            foreach ($data['photos'] as $photo) {
                $animal->photos()->create(['photo_url' => '/images/animals/'.$photo]);
            }

            $animal->medicalNotes()->create([
                'note_date' => $data['note_date'],
                'note' => $data['note'],
            ]);

            $byName[$data['name']] = $animal;
        }

        $applications = [
            [
                'id' => 202, 'animal' => 'Koda', 'applicant' => $clara,
                'reason' => 'We love Koda\'s calm temperament and would enjoy weekend hikes together.',
                'living_condition' => 'Apartment with shared garden • No fenced private yard',
                'experience' => 'Cared for a rescue Labrador for 11 years.',
                'status' => AdoptionStatus::Rejected, 'submitted' => '2026-11-05', 'reviewed' => '2026-11-07',
                'review_notes' => 'Koda requires a fenced yard; we recommend checking small-breed dogs.',
            ],
            [
                'id' => 203, 'animal' => 'Luna', 'applicant' => $clara,
                'reason' => 'Looking for a gentle indoor companion for our quiet home office days.',
                'living_condition' => 'House with fenced yard • No young children • Quiet residential street',
                'experience' => 'Cared for a rescue Labrador for 11 years and familiar with routine vet checkups.',
                'status' => AdoptionStatus::Approved, 'submitted' => '2026-11-14', 'reviewed' => '2026-11-16',
                'review_notes' => 'Great match for a calm household. Meet-and-greet scheduled.',
            ],
            [
                'id' => 204, 'animal' => 'Koda', 'applicant' => $daniel,
                'reason' => 'Want an energetic running partner for early morning jogs.',
                'living_condition' => 'Studio apartment • Near city park',
                'experience' => 'First-time dog adopter, researched shepherd care needs.',
                'status' => AdoptionStatus::Rejected, 'submitted' => '2026-11-17', 'reviewed' => '2026-11-18',
                'review_notes' => 'Living space is too small for a large, high-energy breed.',
            ],
            [
                'id' => 205, 'animal' => 'Luna', 'applicant' => $sinta,
                'reason' => 'Our family would love to give Luna a warm lap to nap on.',
                'living_condition' => 'Landed house with indoor-only cat policy',
                'experience' => 'Two senior cats at home, experienced with shy rescues.',
                'status' => AdoptionStatus::Approved, 'submitted' => '2026-11-18', 'reviewed' => '2026-11-19',
                'review_notes' => 'Home check passed. Adoption paperwork ready.',
            ],
            [
                'id' => 206, 'animal' => 'Pippin', 'applicant' => $nadia,
                'reason' => 'Pippin\'s playful energy matches our active household with kids.',
                'living_condition' => 'House with fenced yard • Children aged 8 and 11',
                'experience' => 'Grew up with beagles; comfortable with puppy training.',
                'status' => AdoptionStatus::Pending, 'submitted' => '2026-11-19', 'reviewed' => null,
                'review_notes' => null,
            ],
            [
                'id' => 207, 'animal' => 'Mochi', 'applicant' => $raka,
                'reason' => 'Work from home and want a curious feline desk companion.',
                'living_condition' => 'Pet-friendly apartment • Enclosed balcony',
                'experience' => 'Fostered two litters of kittens for a local rescue.',
                'status' => AdoptionStatus::Approved, 'submitted' => '2026-11-20', 'reviewed' => '2026-11-21',
                'review_notes' => 'Experienced foster adopter. Approved for pickup this weekend.',
            ],
            [
                'id' => 208, 'animal' => 'Barnaby', 'applicant' => $clara,
                'reason' => 'My partner and I work from home and want a gentle, active companion for daily morning walks in our neighborhood park.',
                'living_condition' => 'House with fenced yard • No young children • Quiet residential street',
                'experience' => 'Cared for a rescue Labrador for 11 years and familiar with routine vet checkups, positive reinforcement training, and balanced nutrition.',
                'status' => AdoptionStatus::Pending, 'submitted' => '2026-11-21', 'reviewed' => null,
                'review_notes' => null,
            ],
        ];

        foreach ($applications as $data) {
            AdoptionApplication::forceCreate([
                'id' => $data['id'],
                'animal_id' => $byName[$data['animal']]->id,
                'applicant_id' => $data['applicant']->id,
                'reason' => $data['reason'],
                'living_condition' => $data['living_condition'],
                'experience' => $data['experience'],
                'contact_phone' => $data['applicant']->phone,
                'status' => $data['status'],
                'reviewed_by' => $data['reviewed'] ? $maya->id : null,
                'review_notes' => $data['review_notes'],
                'created_at' => Carbon::parse($data['submitted'].' 10:00'),
                'updated_at' => Carbon::parse(($data['reviewed'] ?? $data['submitted']).' 15:00'),
            ]);
        }
    }
}