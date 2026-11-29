# Account Settings Page Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Menambahkan tab Account di settings yang menampilkan ringkasan akun dan mengizinkan user menyimpan nomor telepon serta alamat.

**Architecture:** Rute `settings/account` memakai controller `Settings\AccountController` dengan dua aksi, `edit` untuk render Inertia dan `update` untuk menyimpan lewat FormRequest. Ringkasan memakai props `auth.user` yang sudah dibagikan `HandleInertiaRequests`, jadi tidak ada query atau prop baru. Frontend memakai pola Form dari Inertia dan action/route yang dihasilkan Wayfinder.

**Tech Stack:** Laravel 13, Fortify, Inertia, Vue 3, Wayfinder, Pest, PHPStan level 7, Pint.

**Spec:** `docs/superpowers/specs/2026-11-29-account-settings-page-design.md`

## Global Constraints

- Jalankan tes dengan `./vendor/bin/pest`, bukan `php vendor/bin/phpunit`.
- `role` dan `account_status` tidak boleh masuk daftar fillable `User` dan tidak boleh bisa diubah lewat endpoint Account.
- Nama dan email tetap diedit di `settings/profile`; kata sandi, 2FA, dan passkey tetap di `settings/security`.
- Rute baru berada di grup middleware `auth`, tanpa middleware `verified`.
- Teks antarmuka dan toast memakai bahasa Inggris seperti halaman settings lain.
- Commit hanya file yang tercantum di tiap task. Perubahan auth hardening dari sesi sebelumnya masih belum di-commit dan tidak ikut.

## Review Focus

- `role` atau `account_status` dikirim ke `PATCH settings/account` → harus diabaikan, tidak mengubah akun. Diperiksa di Task 2.
- `phone` lebih dari 20 karakter → harus ditolak validasi, bukan error database. Diperiksa di Task 2.
- Guest membuka `settings/account` → harus dialihkan ke halaman login. Diperiksa di Task 1.
- `phone` dan `address` masih null pada user baru → halaman harus tampil tanpa error. Diperiksa di Task 1.
- `address` lebih dari 1000 karakter dikirim → harus ditolak validasi. Diperiksa di Task 2.

---

### Task 1: Rute dan halaman baca Account

**Files:**

- Modify: `routes/settings.php`
- Create: `app/Http/Controllers/Settings/AccountController.php`
- Create: `tests/Feature/Settings/AccountSettingsTest.php`

**Interfaces:**

- Consumes: props `auth.user` dari `HandleInertiaRequests` (sudah memuat `role`, `account_status`, `phone`, `address`, `created_at`).
- Produces: `route('account.edit')` → `GET /settings/account`; `AccountController::edit(Request): Response` merender `settings/Account`; `route('account.update')` → `PATCH /settings/account` dipakai Task 2.

- [ ] **Step 1: Tulis tes yang gagal**

Buat `tests/Feature/Settings/AccountSettingsTest.php`:

```php
<?php

use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('account settings page shows the current account summary', function () {
    $user = User::factory()->create([
        'role' => 'staff',
        'account_status' => 'pending',
        'phone' => '081234567890',
        'address' => 'Jl. Melati No. 5',
    ]);

    $this->actingAs($user)->get(route('account.edit'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('settings/Account')
            ->where('auth.user.role', 'staff')
            ->where('auth.user.account_status', 'pending')
            ->where('auth.user.phone', '081234567890')
            ->where('auth.user.address', 'Jl. Melati No. 5'));
});

test('account settings page renders for a user with empty contact details', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('account.edit'))
        ->assertOk();
});

test('guests are redirected from account settings to login', function () {
    $this->get(route('account.edit'))->assertRedirect(route('login'));
});
```

- [ ] **Step 2: Jalankan tes sampai gagal**

Run: `./vendor/bin/pest --filter=AccountSettingsTest --colors=never`
Expected: FAIL karena `route('account.edit')` belum terdaftar.

- [ ] **Step 3: Tambahkan rute GET**

Di `routes/settings.php`, di dalam grup middleware `auth`, daftarkan `GET settings/account` ke `AccountController::edit` dengan nama `account.edit`. Sisipkan sebelum blok grup kedua agar berdekatan dengan `profile.edit`.

- [ ] **Step 4: Buat aksi edit**

Di `app/Http/Controllers/Settings/AccountController.php`, buat `edit(Request $request): Response` yang mengembalikan `Inertia::render('settings/Account')`.

- [ ] **Step 5: Jalankan tes sampai lulus**

Run: `./vendor/bin/pest --filter=AccountSettingsTest --colors=never`
Expected: PASS (3 tes).

- [ ] **Step 6: Commit**

```bash
git add routes/settings.php app/Http/Controllers/Settings/AccountController.php tests/Feature/Settings/AccountSettingsTest.php
git commit -m "feat: add account settings route and read-only account page"
```

### Task 2: Simpan nomor telepon dan alamat

**Files:**

- Create: `app/Http/Requests/Settings/AccountUpdateRequest.php`
- Modify: `app/Http/Controllers/Settings/AccountController.php`
- Modify: `tests/Feature/Settings/AccountSettingsTest.php`

**Interfaces:**

- Consumes: `route('account.update')` dari Task 1.
- Produces: `AccountUpdateRequest::rules()` dengan kunci `phone` dan `address`; `AccountController::update(AccountUpdateRequest): RedirectResponse`; redirect kembali ke `account.edit` dengan `Inertia::flash('toast', ...)`.

- [ ] **Step 1: Tulis tes yang gagal**

Tambahkan ke `tests/Feature/Settings/AccountSettingsTest.php`:

```php
test('user can save phone and address', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->patch(route('account.update'), [
        'phone' => '081234567890',
        'address' => 'Jl. Melati No. 5',
    ])->assertSessionHasNoErrors();

    expect($user->fresh()->phone)->toBe('081234567890')
        ->and($user->fresh()->address)->toBe('Jl. Melati No. 5');
});

test('account update ignores role and account status', function () {
    $user = User::factory()->create(['role' => 'adopter', 'account_status' => 'active']);

    $this->actingAs($user)->patch(route('account.update'), [
        'phone' => '081234567890',
        'role' => 'admin',
        'account_status' => 'pending',
    ])->assertSessionHasNoErrors();

    expect($user->fresh()->role->value)->toBe('adopter')
        ->and($user->fresh()->account_status)->toBe('active');
});

test('phone longer than twenty characters is rejected', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->patch(route('account.update'), [
        'phone' => str_repeat('1', 21),
    ])->assertSessionHasErrors('phone');
});

test('address longer than one thousand characters is rejected', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->patch(route('account.update'), [
        'address' => str_repeat('a', 1001),
    ])->assertSessionHasErrors('address');
});

test('empty phone and address are stored as null', function () {
    $user = User::factory()->create([
        'phone' => '081234567890',
        'address' => 'Jl. Melati No. 5',
    ]);

    $this->actingAs($user)->patch(route('account.update'), [
        'phone' => '',
        'address' => '',
    ])->assertSessionHasNoErrors();

    expect($user->fresh()->phone)->toBeNull()
        ->and($user->fresh()->address)->toBeNull();
});
```

- [ ] **Step 2: Jalankan tes sampai gagal**

Run: `./vendor/bin/pest --filter=AccountSettingsTest --colors=never`
Expected: FAIL karena rute `PATCH` belum ada.

- [ ] **Step 3: Tambahkan rute PATCH**

Di `routes/settings.php`, daftarkan `PATCH settings/account` ke `AccountController::update` dengan nama `account.update`, bersebelahan dengan rute `GET`.

- [ ] **Step 4: Buat AccountUpdateRequest**

Buat `app/Http/Requests/Settings/AccountUpdateRequest.php` dengan aturan: `phone` → `nullable`, `string`, `max:20`; `address` → `nullable`, `string`, `max:1000`.

- [ ] **Step 5: Tambahkan aksi update**

Di `AccountController::update`, simpan hanya `$request->validated()` ke user yang sedang login, ubah string kosong menjadi null, lalu flash toast `Account updated.` dan redirect ke `account.edit`.

- [ ] **Step 6: Jalankan tes sampai lulus**

Run: `./vendor/bin/pest --filter=AccountSettingsTest --colors=never`
Expected: PASS (8 tes).

- [ ] **Step 7: Commit**

```bash
git add routes/settings.php app/Http/Requests/Settings/AccountUpdateRequest.php app/Http/Controllers/Settings/AccountController.php tests/Feature/Settings/AccountSettingsTest.php
git commit -m "feat: save account contact details with validation"
```

### Task 3: Halaman Vue, menu settings, dan binding Wayfinder

**Files:**

- Create: `resources/js/pages/settings/Account.vue`
- Modify: `resources/js/layouts/settings/Layout.vue`
- Generated: `resources/js/actions/App/Http/Controllers/Settings/AccountController.ts`, `resources/js/routes/account/index.ts`
- Modify: `tests/Feature/Settings/AccountSettingsTest.php`

**Interfaces:**

- Consumes: `AccountController.update.form()` dari file action hasil generate; `edit` dari `@/routes/account`; props `auth.user` lewat `usePage`.
- Produces: tab "Account" di sidebar settings dan halaman `settings/Account` yang bisa dipakai user.

- [ ] **Step 1: Tulis tes yang gagal**

Tambahkan ke `tests/Feature/Settings/AccountSettingsTest.php`:

```php
test('account page component and generated bindings exist', function () {
    expect(file_exists(resource_path('js/pages/settings/Account.vue')))->toBeTrue()
        ->and(file_exists(resource_path('js/actions/App/Http/Controllers/Settings/AccountController.ts')))->toBeTrue()
        ->and(file_exists(resource_path('js/routes/account/index.ts')))->toBeTrue()
        ->and(file_get_contents(resource_path('js/layouts/settings/Layout.vue')))->toContain("title: 'Account'");
});
```

- [ ] **Step 2: Jalankan tes sampai gagal**

Run: `./vendor/bin/pest --filter=AccountSettingsTest --colors=never`
Expected: FAIL karena file komponen dan binding belum ada.

- [ ] **Step 3: Buat halaman Account.vue**

Buat `Account.vue` mengikuti pola `settings/Profile.vue`: `Head`, `Heading` dengan judul `Account` dan deskripsi singkat, tiga baris ringkasan (Role, Account status, Member since) yang hanya dibaca dari `auth.user`, lalu form `phone` dan `address` memakai `Form v-bind="AccountController.update.form()"`, `Input`, `Label`, `InputError`, dan tombol `Save`.

- [ ] **Step 4: Tambahkan menu Account**

Tambahkan item `Account` dengan ikon Lucide di `sidebarNavItems` pada `resources/js/layouts/settings/Layout.vue`, setelah `Profile`.

- [ ] **Step 5: Generate binding Wayfinder**

Run: `php artisan wayfinder:generate`

- [ ] **Step 6: Jalankan tes sampai lulus**

Run: `./vendor/bin/pest --filter=AccountSettingsTest --colors=never`
Expected: PASS (9 tes).

- [ ] **Step 7: Verifikasi seluruh proyek**

Run: `composer ci:check && npm run build`
Expected: Pint, PHPStan, vue-tsc, seluruh Pest, dan build frontend lulus.

- [ ] **Step 8: Commit**

```bash
git add resources/js/pages/settings/Account.vue resources/js/layouts/settings/Layout.vue resources/js/actions/App/Http/Controllers/Settings/AccountController.ts resources/js/routes/account tests/Feature/Settings/AccountSettingsTest.php
git commit -m "feat: add account settings tab with contact details form"
```
