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

    expect($layout)->toContain("role !== 'admin' && role !== 'staff'");
});

test('public layout hides its footer on settings pages', function () {
    $layout = file_get_contents(resource_path('js/layouts/PublicLayout.vue'));

    expect($layout)->toContain("startsWith('settings/')")
        ->and($layout)->toContain('<PublicFooter v-if="!isSettingsPage"');
});
