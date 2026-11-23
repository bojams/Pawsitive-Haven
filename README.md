# Pawsitive Haven

Sistem Manajemen Shelter & Adopsi Hewan Rescue berbasis web, dibangun dengan **Laravel 12 + Vue 3 starter kit (Inertia.js)**. Mengacu pada dokumen SRS/SDS "Sistem Manajemen Shelter & Adopsi Hewan", dengan penyesuaian stack: arsitektur decoupled Node/React pada SRS diganti menjadi Laravel + Inertia Vue sesuai kebutuhan proyek (autentikasi sesi + role, bukan JWT terpisah).

## Fitur

- **Autentikasi & role** (FR-001): registrasi (default `adopter`), login, pembatasan akses `admin` / `staff` / `adopter` via middleware `role`.
- **Manajemen hewan** (FR-002, FR-006): CRUD hewan oleh admin/staff, upload foto, rekam kesehatan (catatan medis, vaksinasi, steril).
- **Katalog publik** (FR-003): pencarian, filter (spesies, kelamin, ukuran, status), sorting, pagination — tanpa login.
- **Pengajuan & verifikasi adopsi** (FR-004, FR-007): adopter mengajukan hewan `available`, duplikasi pengajuan pending dicegah, admin/staff menyetujui/menolak dengan catatan review. Saat disetujui, status hewan otomatis `adopted` dan pengajuan pending lain untuk hewan itu ikut ditolak.
- **Dashboard** (FR-005): total hewan, tersedia, diadopsi, pengajuan pending, adopsi bulan ini.

## Menjalankan

```bash
composer install
npm install
cp .env.example .env        # lalu sesuaikan
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm run build               # atau: npm run dev
php artisan serve
```

Buka http://localhost:8000. Akun demo (password: `password`):

| Role    | Email                  |
| ------- | ---------------------- |
| Admin   | admin@pawsitive.test   |
| Staff   | staff@pawsitive.test   |
| Adopter | adopter@pawsitive.test |

### Database

Default pengembangan memakai SQLite (tanpa setup). Untuk MySQL sesuai SRS, buat database `pawsitive_haven`, lalu di `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pawsitive_haven
DB_USERNAME=root
DB_PASSWORD=...
```

Migrasi sudah mengikuti skema SRS (kolom memakai konvensi snake_case Laravel: `ageMonths` → `age_months`, dst.) lengkap dengan index pada `status`, `(species, gender)`, `created_at`, `animal_id`, `applicant_id`.

## Struktur Folder

```
app/
├── Enums/                  # UserRole, AnimalStatus, AnimalGender, AnimalSize, AdoptionStatus
├── Http/
│   ├── Controllers/
│   │   ├── Admin/          # Dashboard, AnimalController (CRUD), AdoptionController (verifikasi)
│   │   ├── CatalogController.php        # katalog publik + detail
│   │   ├── AdoptionApplicationController.php  # pengajuan milik adopter
│   │   └── DashboardController.php      # pengarah dashboard sesuai role
│   ├── Middleware/         # EnsureUserHasRole (alias: role)
│   └── Requests/           # validasi form (AnimalRequest, StoreAdoptionRequest, ReviewAdoptionRequest)
├── Models/                 # User, Animal, AnimalPhoto, AnimalMedicalNote, AdoptionApplication
└── Services/
    └── AdoptionService.php # logika bisnis adopsi (submit, review, cancel) dalam transaksi DB

database/
├── migrations/             # skema sesuai SRS + indexing
├── factories/              # factory untuk testing
└── seeders/                # akun demo + 8 hewan contoh

resources/js/
├── pages/
│   ├── catalog/            # Index (katalog publik), Show (detail + form adopsi)
│   ├── adopter/            # MyAdoptions (pengajuan saya)
│   ├── admin/              # Dashboard, animals/{Index,Form}, adoptions/Index
│   ├── auth/ & settings/   # bawaan starter kit
│   └── Welcome.vue         # landing page
├── components/
│   ├── animals/            # AnimalCard, AnimalStatusBadge
│   ├── adoptions/          # AdoptionStatusBadge
│   ├── ui/                 # komponen dasar (shadcn-vue)
│   └── Pagination.vue
├── composables/            # useMainNav (menu sesuai role), dll.
├── layouts/                # AppLayout (login), PublicLayout (publik), AuthLayout
├── lib/                    # labels.ts (label Indonesia), utils
├── routes/ & actions/      # GENERATED oleh Wayfinder — jangan diedit manual
└── types/                  # tipe TypeScript (models.ts, auth.ts)

routes/web.php              # semua route: publik, adopter, admin (prefix /admin)
tests/Feature/              # CatalogTest, AnimalManagementTest, AdoptionTest, AdminDashboardTest
```

## Perintah Penting

```bash
php artisan test            # test backend (Pest)
npm run types:check         # cek tipe TypeScript
npm run build               # build frontend (sekaligus regenerate Wayfinder)
vendor/bin/pint             # rapikan style PHP
```

Catatan: setelah mengubah `routes/web.php` atau controller, jalankan `npm run dev`/`npm run build` agar route helper TypeScript (`resources/js/routes`) diperbarui otomatis oleh Wayfinder.

## Penyesuaian dari SRS

- Stack: Laravel + Inertia Vue (bukan Node Express + React terpisah). Komunikasi memakai protokol Inertia di atas sesi Laravel, bukan REST JWT; pembatasan role tetap setara (middleware `role:admin,staff`).
- Kolom database snake_case mengikuti konvensi Laravel; relasi dan index tetap sesuai SRS.
- Duplikasi pengajuan (409 pada SRS) dikembalikan sebagai error validasi Inertia agar tampil di form.
- Hewan yang sudah memiliki riwayat pengajuan tidak bisa dihapus (integritas referensial, sesuai FK tanpa cascade pada SRS).
- Verifikasi email tidak diaktifkan (tidak diminta SRS).
