# Settings Sidebar and Footer Layout Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Turn the settings tabs into a full-height left sidebar, move the Settings heading into the right content column, and place the footer under that right column.

**Architecture:** `resources/js/layouts/settings/Layout.vue` owns the new two-column structure. `resources/js/layouts/PublicLayout.vue` stops rendering its own footer on settings pages so the footer appears exactly once, inside the right column. The existing role-aware `SettingsShell` remains the outer shell.

**Tech Stack:** Laravel 12, Inertia.js, Vue 3, Tailwind CSS 4, Pest.

**Spec:** `docs/superpowers/specs/2026-11-29-settings-sidebar-footer-layout-design.md`

## Global Constraints

- Adopter settings must keep `PublicLayout`; staff/admin settings must keep `AppLayout` with staff navigation.
- Do not re-add `verified` middleware to settings routes.
- Do not change Profile, Account, Security, or Appearance page contents.
- Do not add database columns or dependencies.
- Generated Wayfinder bindings are gitignored; tests must not depend on them.
- All commits stay local on `main`.

## Review Focus

- Narrow viewport below `lg`: the tabs must stack above the content and the heading must still be readable. Verified in Task 2 browser check at 390 px.
- Staff/admin role: no public footer may appear in the staff settings column. Covered by Task 1 role guard test.
- Adopter role: footer appears once, inside the right column, not duplicated by `PublicLayout`. Covered by Task 2 test and browser check.
- Scrolling a long settings page: tabs must stay visible inside the left column. Covered by Task 1 sticky-class assertion and browser check.
- Active tab highlight must survive the restructure. Covered by Task 1 preserved-nav assertion and browser check.

---

### Task 1: Restructure the settings layout

**Files:**

- Modify: `resources/js/layouts/settings/Layout.vue`
- Test: `tests/Feature/Settings/SettingsLayoutTest.php` (new)

**Interfaces:**

- Consumes: `NavItem` list already declared in `Layout.vue`; `usePage()` shared auth props with `User.role`.
- Produces: two-column settings layout; right column contains heading, slot, and optional public footer.

- [ ] **Step 1: Write the failing tests**

Create `tests/Feature/Settings/SettingsLayoutTest.php`:

```php
<?php

test('settings heading sits inside the content column', function () {
    $layout = file_get_contents(resource_path('js/layouts/settings/Layout.vue'));

    expect(strpos($layout, 'Manage your profile and account settings'))->toBeGreaterThan(
        strpos($layout, '</aside>'),
    );
});

test('settings tabs stay visible while scrolling', function () {
    $layout = file_get_contents(resource_path('js/layouts/settings/Layout.vue'));

    expect($layout)->toContain('lg:sticky lg:top-24')
        ->and($layout)->toContain('aria-label="Settings"');
});

test('staff settings do not render the public footer', function () {
    $layout = file_get_contents(resource_path('js/layouts/settings/Layout.vue'));

    expect($layout)->toContain("role.value !== 'admin' && role.value !== 'staff'");
});
```

- [ ] **Step 2: Run the tests to verify they fail**

Run: `./vendor/bin/pest --filter=SettingsLayoutTest --colors=never`
Expected: FAIL on the heading order and missing sticky/role strings.

- [ ] **Step 3: Implement the two-column layout in `resources/js/layouts/settings/Layout.vue`**

- Import `usePage` from `@inertiajs/vue3`, `computed` from `vue`, `PublicFooter` from `@/components/PublicFooter.vue`, and `type User` from `@/types`.
- Add `const page = usePage<{ auth: { user: User | null } }>();` and `const role = computed(() => page.props.auth.user?.role);`.
- In `<template>`, keep the outer `div class="px-4 py-6"`. Inside it, place a `flex flex-col lg:flex-row lg:space-x-12` row.
- First child: `<aside class="w-full max-w-xl lg:w-48 lg:shrink-0">` containing the existing `<nav aria-label="Settings">` with `class="flex flex-col space-y-1 space-x-0 lg:sticky lg:top-24"` and the unchanged `Button`/`Link` loop. Close with `</aside>`.
- Second child: `<Separator class="my-6 lg:hidden" />` unchanged.
- Third child: `<div class="flex min-w-0 flex-1 flex-col">` containing:
    - `<Heading title="Settings" description="Manage your profile and account settings" />`;
    - `<section class="my-12 max-w-xl space-y-12"><slot /></section>`;
    - `<PublicFooter v-if="role !== 'admin' && role !== 'staff'" class="mt-auto" />`.
- Remove the old heading above the row and the old `div class="flex-1 md:max-w-2xl"` wrapper.

- [ ] **Step 4: Run the tests to verify they pass**

Run: `./vendor/bin/pest --filter=SettingsLayoutTest --colors=never`
Expected: PASS, 3 tests.

- [ ] **Step 5: Commit**

```bash
git add resources/js/layouts/settings/Layout.vue tests/Feature/Settings/SettingsLayoutTest.php
git commit -m "refactor: give settings a full-height sidebar and right-side heading"
```

### Task 2: Stop PublicLayout from duplicating the footer on settings pages

**Files:**

- Modify: `resources/js/layouts/PublicLayout.vue`
- Test: `tests/Feature/Settings/SettingsLayoutTest.php`

**Interfaces:**

- Consumes: Inertia `page.component` string; `PublicFooter` already imported in `PublicLayout.vue`.
- Produces: footer rendered only once on adopter settings pages.

- [ ] **Step 1: Write the failing test**

Append to `tests/Feature/Settings/SettingsLayoutTest.php`:

```php
test('public layout hides its footer on settings pages', function () {
    $layout = file_get_contents(resource_path('js/layouts/PublicLayout.vue'));

    expect($layout)->toContain("startsWith('settings/')")
        ->and($layout)->toContain('<PublicFooter v-if="!isSettingsPage"');
});
```

- [ ] **Step 2: Run the test to verify it fails**

Run: `./vendor/bin/pest --filter='public layout hides its footer' --colors=never`
Expected: FAIL because `PublicLayout.vue` has no `isSettingsPage`.

- [ ] **Step 3: Implement the guard in `resources/js/layouts/PublicLayout.vue`**

- Import `usePage` from `@inertiajs/vue3` and `computed` from `vue`.
- Add `const isSettingsPage = computed(() => usePage().component.startsWith('settings/'));`.
- Change `<PublicFooter />` to `<PublicFooter v-if="!isSettingsPage" />`.

- [ ] **Step 4: Verify tests and full checks**

Run: `./vendor/bin/pest --filter=SettingsLayoutTest --colors=never` then `composer ci:check` then `npm run build`.
Expected: settings layout tests PASS; CI reports 0 errors and all Pest tests passing; build succeeds.

- [ ] **Step 5: Browser check**

At `http://127.0.0.1:8001/settings/profile`, check as adopter and as staff:

- Adopter: one footer, under the right column, heading on the right, tabs in a full-height left column.
- Staff: staff sidebar still present, settings tabs and heading on the right, no public footer.
- At 390 px: tabs stack above the content and no horizontal overflow.

- [ ] **Step 6: Commit**

```bash
git add resources/js/layouts/PublicLayout.vue tests/Feature/Settings/SettingsLayoutTest.php
git commit -m "fix: render the footer once inside the settings content column"
```
