# Halaman Account di Settings — desain singkat

Tanggal: 2026-11-29
Proyek: Pawsitive-Haven

## Intent dan alasan

User meminta tab Account tersendiri di area settings. Data akun seperti role, status, dan tanggal bergabung saat ini tidak terlihat oleh user yang sedang login. Kolom `phone` dan `address` sudah ada di database, tetapi belum ada form yang mengisinya. Halaman ini mengisi dua celah itu tanpa mengubah aturan keamanan yang baru diperbaiki.

## Goals

- Tab "Account" baru di sidebar settings, setelah Profile.
- Ringkasan (lihat saja): role, status akun, tanggal bergabung.
- Contact details (bisa disimpan): nomor telepon dan alamat.
- Simpan memakai Inertia Form dan toast sukses, mengikuti pola halaman Profile/Security.
- Rute, controller, request, halaman Vue, menu, dan test.

## Non-goals

- Tidak mengubah halaman Profile (nama/email) maupun Security (password, 2FA, passkey).
- Tidak menambah kolom database.
- Tidak mengubah halaman admin `/admin/users`.
- Tidak memberi user kemampuan mengubah role atau status akun.

## Anti-goals

- User bisa mengubah status pending/active sendiri. Ini akan membatalkan perbaikan auth sebelumnya.
- Duplikasi form nama dan email di halaman Account.

## Constraints

- Laravel 13 + Fortify + Inertia/Vue + Pest.
- `User` fillable: `name`, `email`, `password`, `phone`, `address`. `role` dan `account_status` sengaja di luar fillable.
- `HandleInertiaRequests` sudah mengirim `auth.user` lengkap dengan `role`, `account_status`, `phone`, `address`, `created_at`. Tipe `User` di `resources/js/types/auth.ts` juga sudah memuat field itu, jadi ringkasan tidak butuh prop tambahan.
- Rute settings berada di grup middleware `auth`. Middleware `verified` sudah dilepas karena verifikasi email dimatikan.
- Route dan action TypeScript dihasilkan Wayfinder lewat Vite saat `npm run build` atau `npm run dev`, jadi perlu regenerate setelah rute baru.
- CI: `composer ci:check` (Pint, PHPStan level 7, format dan lint Vue, vue-tsc, Pest).

## Approaches

1. **Ringkasan + kontak** (dipilih). Halaman baru, ringkasan lihat saja, form phone dan alamat. Tidak menyentuh aturan role/status, dampaknya paling kecil.
2. **Gantikan tab Profile**. Semua data akun jadi satu halaman. Lebih sedikit tab, tapi mengubah halaman dan test yang sudah ada.
3. **Khusus admin**. Tumpang tindih dengan `/admin/users` yang sudah ada.

## Keputusan implementasi

- `GET settings/account` → `Settings\AccountController@edit`, nama `account.edit`.
- `PATCH settings/account` → `Settings\AccountController@update`, nama `account.update`.
- `AccountUpdateRequest`: `phone` nullable, string, maks 20; `address` nullable, string, maks 1000.
- `update()` memakai `fill($request->validated())` lalu `save()`, kemudian `Inertia::flash('toast', ...)` sukses.
- `Account.vue` memakai `@/actions/App/Http/Controllers/Settings/AccountController` serta `Heading`, `InputError`, `Button`, `Input`, `Label`.
- Menu "Account" ditambahkan di `resources/js/layouts/settings/Layout.vue` dengan ikon Lucide.
- Test Pest baru: halaman render dengan ringkasan benar, user bisa menyimpan phone dan alamat, dan user tidak bisa mengirim `role`/`account_status` lewat endpoint ini.

## Yang tersisa untuk builder

- Detail ikon dan susunan UI mengikuti gaya halaman settings yang ada.
- Pesan toast memakai bahasa Inggris seperti halaman settings lain, misalnya `Account updated.`
- Kalau ada konflik dengan hasil generate Wayfinder, ikuti pola file generated yang sudah ada.
