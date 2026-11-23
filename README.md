# Pawsitive Haven

Sistem Manajemen Shelter & Adopsi Hewan Rescue berbasis web, dibangun dengan **Laravel 12 + Vue 3 starter kit (Inertia.js)**. Mengacu pada dokumen SRS/SDS "Sistem Manajemen Shelter & Adopsi Hewan", dengan penyesuaian stack: arsitektur decoupled Node/React pada SRS diganti menjadi Laravel + Inertia Vue sesuai kebutuhan proyek (autentikasi sesi + role, bukan JWT terpisah).

## Fitur

- **Autentikasi & role** (FR-001): registrasi (default `adopter`), login, pembatasan akses `admin` / `staff` / `adopter` via middleware `role`.
- **Manajemen hewan** (FR-002, FR-006): CRUD hewan oleh admin/staff, upload foto, rekam kesehatan (catatan medis, vaksinasi, steril).
- **Katalog publik** (FR-003): pencarian, filter (spesies, kelamin, ukuran, status), sorting, dan pagination tanpa login.
- **Pengajuan & verifikasi adopsi** (FR-004, FR-007): adopter mengajukan hewan `available`, duplikasi pengajuan pending dicegah, admin/staff menyetujui/menolak dengan catatan review. Saat disetujui, status hewan otomatis `adopted` dan pengajuan pending lain untuk hewan itu ikut ditolak.
- **Dashboard** (FR-005): total hewan, tersedia, diadopsi, pengajuan pending, adopsi bulan ini.
- **Antarmuka sesuai rancangan**: katalog, detail hewan, halaman About, form pelamaran mandiri, panel verifikasi, dan kelola pengguna memakai label bahasa Inggris serta aset foto dari berkas Figma. Rules admin memakai sidebar tersendiri, sedangkan halaman publik memakai header dan footer yang sama.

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

| Role    | Email                             | Keterangan                  |
| ------- | --------------------------------- | --------------------------- |
| Admin   | maya.sari@pawsitivehaven.org      | Lead Staff, kelola pengguna |
| Staff   | andi.p@pawsitivehaven.org         | Verifikasi pengajuan        |
| Staff   | bima.l@pawsitivehaven.org         | Status undangan `pending`   |
| Adopter | clara.wijaya@example.com          | Punya riwayat pengajuan     |

Akun adopter lain di seeder: `raka.pratama@example.com`, `nadia.kusuma@example.com`, `sinta.dewi@example.com`, dan `daniel.santoso@example.com`. Seluruh tampilan memakai label bahasa Inggris sesuai rancangan Figma, sementara komentar kode dan dokumentasi ini tetap bahasa Indonesia.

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

Primary key tabel domain (`users`, `animals`, `animal_photos`, `animal_medical_notes`, `adoption_applications`) memakai UUID v4, begitu pula kolom foreign key-nya. Tabel `passkeys`, `sessions`, dan tabel antrean tetap memakai skema bawaan Fortify/Laravel. ID di URL tidak lagi berurutan, jadi tidak bisa ditebak. Karena tipe route di Wayfinder dibaca dari skema database, jalankan `php artisan wayfinder:generate` setelah mengubah skema. Database lama yang masih memakai ID angka perlu diisi ulang dengan `php artisan migrate:fresh --seed`.

## Struktur Folder

```
app/
├── Enums/                  # UserRole, AnimalStatus, AnimalGender, AnimalSize, AdoptionStatus
├── Http/
│   ├── Controllers/
│   │   ├── Admin/          # Dashboard, AnimalController (CRUD), AdoptionController, UserController
│   │   ├── CatalogController.php        # katalog publik + detail hewan
│   │   ├── AdoptionApplicationController.php  # pengajuan milik adopter
│   │   └── DashboardController.php      # pengarah dashboard sesuai role
│   ├── Middleware/         # EnsureUserHasRole (alias: role)
│   └── Requests/           # validasi form (AnimalRequest, StoreAdoptionRequest, ReviewAdoptionRequest)
├── Models/                 # User, Animal, AnimalPhoto, AnimalMedicalNote, AdoptionApplication
└── Services/
    └── AdoptionService.php # logika bisnis adopsi (submit, review, cancel) dalam transaksi DB

database/
├── migrations/             # skema sesuai SRS + indexing + kolom rancangan
├── factories/              # factory untuk testing
└── seeders/                # akun demo + 6 hewan contoh + 7 pengajuan

public/images/
├── animals/                # foto hewan hasil ekstraksi rancangan
└── about/                  # foto tim dan shelter untuk halaman About

resources/js/
├── pages/
│   ├── catalog/            # Index (katalog publik), Show (detail hewan)
│   ├── adopter/            # MyAdoptions, Apply (form pengajuan mandiri)
│   ├── admin/              # Dashboard, animals/{Index,AnimalFormPanel},
│   │                       # adoptions/{Index,Verify}, users/Index
│   ├── auth/ & settings/   # Login dan Register bergaya rancangan, halaman pengaturan
│   └── About.vue           # profil shelter
├── components/
│   ├── animals/            # AnimalCard, AnimalStatusBadge
│   ├── adoptions/          # AdoptionStatusBadge
│   ├── ui/                 # komponen dasar (shadcn-vue)
│   ├── PublicHeader.vue, PublicFooter.vue, PawLogo.vue
│   ├── IconInput.vue, SelectField.vue, StatusPill.vue
│   └── Pagination.vue
├── composables/            # useMainNav (menu sesuai role), dll.
├── layouts/                # AppLayout (admin), PublicLayout, ApplyLayout, AuthLayout
├── lib/                    # labels.ts (label Inggris sesuai Figma), utils
├── routes/ & actions/      # GENERATED oleh Wayfinder, jangan diedit manual
└── types/                  # tipe TypeScript (models.ts, auth.ts)

routes/web.php              # semua route: publik, adopter, admin (prefix /admin)
tests/Feature/              # CatalogTest, AnimalManagementTest, AdoptionTest,
                            # AdminDashboardTest, RedesignPagesTest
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
