# Pawsitive Haven

Sistem Manajemen Shelter & Adopsi Hewan Rescue berbasis web, dibangun dengan **Laravel 13 + Vue 3 starter kit (Inertia.js)**. Mengacu pada dokumen SRS/SDS "Sistem Manajemen Shelter & Adopsi Hewan", dengan penyesuaian stack: arsitektur decoupled Node/React pada SRS diganti menjadi Laravel + Inertia Vue sesuai kebutuhan proyek (autentikasi sesi + role, bukan JWT terpisah).

## Fitur

- **Autentikasi & role** (FR-001): registrasi (default `adopter`), login, pembatasan akses `admin` / `staff` / `adopter` via middleware `role`.
- **Manajemen hewan** (FR-002, FR-006): CRUD hewan oleh admin/staff, upload foto, rekam kesehatan (catatan medis, vaksinasi, steril).
- **Katalog publik** (FR-003): pencarian, filter (spesies, kelamin, ukuran, status), sorting, dan pagination tanpa login.
- **Pengajuan & verifikasi adopsi** (FR-004, FR-007): adopter mengajukan hewan `available`, duplikasi pengajuan pending dicegah, admin/staff menyetujui/menolak dengan catatan review. Saat disetujui, status hewan otomatis `adopted` dan pengajuan pending lain untuk hewan itu ikut ditolak.
- **Dashboard** (FR-005): total hewan, tersedia, diadopsi, pengajuan pending, adopsi bulan ini.
- **Antarmuka sesuai rancangan**: katalog, detail hewan, halaman About, form pelamaran mandiri, panel verifikasi, dan kelola pengguna memakai label bahasa Inggris serta aset foto dari berkas Figma. Rules admin memakai sidebar tersendiri, sedangkan halaman publik memakai header dan footer yang sama.

## Yang harus disiapkan

Pasang dulu alat ini di komputer:

- PHP 8.3 atau lebih baru, dengan ekstensi `pdo_mysql`, `mbstring`, `xml`, `curl`, `zip`, dan `gd`.
- Composer.
- Node.js 20 LTS atau lebih baru, beserta npm.
- MySQL 8. Cara paling mudah memakai Docker, tetapi MySQL yang sudah terpasang langsung di komputer juga boleh.
- Git.

## Menyiapkan database

Aplikasi ini memakai database bernama `pawsitive-haven` di MySQL. Karena namanya memakai tanda hubung, perintah SQL di bawah menuliskannya di dalam tanda backtick.

### Cara 1: MySQL lewat Docker

Cara ini berlaku sama untuk Windows dan Linux, jadi tidak perlu perintah berbeda. Pasang Docker Desktop di Windows atau Docker Engine di Linux, lalu buka terminal dan jalankan:

```bash
docker run --name mysql-pawsitive \
  -e MYSQL_ALLOW_EMPTY_PASSWORD=yes \
  -e MYSQL_DATABASE=pawsitive-haven \
  -p 3306:3306 \
  -d mysql:8.4
```

Tunggu sekitar 10 sampai 20 detik sampai MySQL benar-benar siap menerima koneksi. Cek dengan `docker ps`. Kalau container sudah pernah dibuat dan sedang mati, cukup jalankan `docker start mysql-pawsitive`, jangan menjalankan perintah `docker run` lagi.

Container ini memakai akun root tanpa kata sandi supaya cocok dengan `.env.example`. Pengaturan seperti ini hanya untuk komputer sendiri, jangan dipakai di server yang bisa diakses orang lain. Kalau Anda lebih suka memakai kata sandi, ganti `MYSQL_ALLOW_EMPTY_PASSWORD=yes` dengan `MYSQL_ROOT_PASSWORD=kata-sandi-anda`, lalu isi `DB_PASSWORD` di `.env` dengan kata sandi itu. Kalau port 3306 sudah dipakai layanan lain di komputer, ganti bagian `-p 3306:3306` menjadi `-p 3307:3306`, lalu sesuaikan `DB_PORT=3307` di berkas `.env` supaya aplikasi tetap bisa terhubung ke database.

### Cara 2: MySQL yang terpasang langsung

Di Windows, jalankan MySQL lewat panel XAMPP terlebih dahulu. Di Linux, jalankan `sudo systemctl start mysql` atau `sudo systemctl start mariadb`, sesuai layanan yang terpasang.

Buka terminal MySQL sebagai root, lalu jalankan perintah ini sekali saja:

```sql
CREATE DATABASE IF NOT EXISTS `pawsitive-haven` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Kalau kata sandi root MySQL kosong, seperti di XAMPP, buka MySQL dengan `mysql -u root` tanpa `-p`. Kalau ada kata sandi, pakai `mysql -u root -p` dan isi `DB_PASSWORD` di `.env` dengan kata sandi itu.

### Mengisi berkas `.env`

Salin contoh berkas `.env` dulu.

Linux atau macOS:

```bash
cp .env.example .env
```

Windows PowerShell:

```powershell
copy .env.example .env
```

Lalu buka `.env` dengan editor teks dan isi bagian database seperti ini:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pawsitive-haven
DB_USERNAME=root
DB_PASSWORD=
```

Nilai di atas sudah sama dengan `.env.example`. Kalau root MySQL Anda memakai kata sandi, isi `DB_PASSWORD` dengan kata sandi itu. Port `3306` sudah sesuai kalau MySQL berjalan di komputer yang sama dengan aplikasi.

## Menjalankan aplikasi

### Linux

Buka terminal di dalam folder proyek, lalu jalankan:

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm run build
composer dev
```

Lalu buka http://localhost:8000 di browser Anda. Tekan `Ctrl+C` di terminal untuk menghentikan aplikasi.

Saat dijalankan, `composer dev` menyalakan server web, pengelola antrean, dan Vite dalam satu proses. Kalau ingin memisahkannya, buka dua terminal dan jalankan `php artisan serve` di terminal pertama serta `npm run dev` di terminal kedua.

### Windows

Buka PowerShell di dalam folder proyek, lalu jalankan:

```powershell
composer install
npm install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm run build
composer dev
```

Setelah itu, buka http://localhost:8000 di browser. Tekan `Ctrl+C` di terminal untuk menghentikan aplikasi.

Kalau perintah `php`, `composer`, atau `npm` tidak dikenali, tambahkan folder tempat alat itu berada ke `PATH` Windows. Pada XAMPP, php biasanya ada di `C:\xampp\php`. Kalau `php artisan storage:link` gagal karena izin, jalankan PowerShell sebagai Administrator lalu ulangi perintah itu.

### Mulai dari data kosong

Saat dijalankan untuk pertama kali, `migrate --seed` mengisi database dengan 8 akun, 6 hewan, dan 7 pengajuan contoh. Kalau database sudah berisi dan ingin mengulang dari awal, jalankan:

```bash
php artisan migrate:fresh --seed
```

Perintah itu menghapus seluruh isi tabel sebelum mengisinya lagi. Jangan dipakai kalau datanya masih dibutuhkan.

### Cara cepat tanpa MySQL

Untuk mencoba tampilan saja, Anda bisa memakai SQLite. Ubah `DB_CONNECTION=sqlite` di `.env`, lalu buat berkas kosongnya dengan `touch database/database.sqlite` di Linux atau `New-Item database\database.sqlite -ItemType File` di PowerShell. Pengaturan `DB_HOST` sampai `DB_PASSWORD` tidak dipakai SQLite, jadi boleh dibiarkan. Cara ini cukup untuk melihat katalog serta mencoba login. Untuk menguji alur pengajuan dan verifikasi adopsi sampai tuntas, tetap pakai MySQL karena seeder serta relasi datanya sudah disiapkan untuk skema itu.

Akun demo (password: `password`):

| Role    | Email                        | Keterangan                  |
| ------- | ---------------------------- | --------------------------- |
| Admin   | maya.sari@pawsitivehaven.org | Lead Staff, kelola pengguna |
| Staff   | andi.p@pawsitivehaven.org    | Verifikasi pengajuan        |
| Staff   | bima.l@pawsitivehaven.org    | Status undangan `pending`   |
| Adopter | clara.wijaya@example.com     | Punya riwayat pengajuan     |

Akun adopter lain di seeder: `raka.pratama@example.com`, `nadia.kusuma@example.com`, `sinta.dewi@example.com`, dan `daniel.santoso@example.com`. Seluruh tampilan memakai label bahasa Inggris sesuai rancangan Figma, sementara komentar kode dan dokumentasi ini tetap bahasa Indonesia.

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
│   ├── ui/                 # komponen dasar shadcn-vue, satu folder + index.ts
│   ├── PublicHeader.vue, PublicFooter.vue, PawLogo.vue
│   ├── IconInput.vue, SelectField.vue, StatusPill.vue
│   └── Pagination.vue
├── composables/            # useAppearance, useCurrentUrl, useTwoFactorAuth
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
