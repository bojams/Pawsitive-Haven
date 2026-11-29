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

test('settings layout does not render its own footer', function () {
    $layout = file_get_contents(resource_path('js/layouts/settings/Layout.vue'));

    expect($layout)->not->toContain('PublicFooter')
        ->and($layout)->not->toContain('role !==');
});

test('public layout keeps the single bottom footer on settings pages', function () {
    $layout = file_get_contents(resource_path('js/layouts/PublicLayout.vue'));

    expect($layout)->toContain('<PublicFooter />')
        ->and($layout)->not->toContain('isSettingsPage');
});
