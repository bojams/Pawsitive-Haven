<?php

test('delete account section is placed below the profile form', function () {
    $profile = file_get_contents(resource_path('js/pages/settings/Profile.vue'));

    expect(strpos($profile, '<DeleteUser />'))->toBeGreaterThan(
        strpos($profile, '</Form>'),
    );
});

test('delete account warning keeps a strong red color in both themes', function () {
    $component = file_get_contents(resource_path('js/components/DeleteUser.vue'));

    expect($component)->toContain('text-rose-ink')
        ->and($component)->not->toContain('dark:text-red-100');
});
