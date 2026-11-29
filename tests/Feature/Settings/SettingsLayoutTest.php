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
