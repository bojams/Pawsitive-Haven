<?php

test('settings pages do not always use the staff shell', function () {
    $app = file_get_contents(resource_path('js/app.ts'));

    expect($app)->toContain("case name.startsWith('settings/'):")
        ->and($app)->toContain('SettingsShell, SettingsLayout')
        ->and($app)->not->toContain('[AppLayout, SettingsLayout]');
});

test('settings shell picks the public shell for adopters and the staff shell for staff', function () {
    $shell = file_get_contents(resource_path('js/layouts/settings/Shell.vue'));

    expect($shell)->toContain('isStaff.value ? AppLayout : PublicLayout')
        ->and($shell)->toContain("=== 'admin'")
        ->and($shell)->toContain("=== 'staff'");
});

test('settings sidebar still exposes all four settings tabs', function () {
    $layout = file_get_contents(resource_path('js/layouts/settings/Layout.vue'));

    expect($layout)->toContain("title: 'Profile'")
        ->and($layout)->toContain("title: 'Account'")
        ->and($layout)->toContain("title: 'Security'")
        ->and($layout)->toContain("title: 'Appearance'");
});

test('staff layout exposes links to settings and public catalog', function () {
    $layout = file_get_contents(resource_path('js/layouts/AppLayout.vue'));

    expect($layout)->toContain('profileEdit().url')
        ->and($layout)->toContain('catalogIndex().url');
});

test('mobile header menu exposes a settings link for authenticated users', function () {
    $header = file_get_contents(resource_path('js/components/PublicHeader.vue'));
    $mobileSection = strstr($header, 'md:hidden');

    expect($mobileSection)->not->toBeFalse()
        ->and($mobileSection)->toContain('profileEdit().url');
});
