<?php

test('delete account warning is placed before the profile form', function () {
    $profile = file_get_contents(resource_path('js/pages/settings/Profile.vue'));

    expect(strpos($profile, '<DeleteUser />'))->toBeLessThan(
        strpos($profile, 'Update your name and email address'),
    );
});

test('delete account warning keeps a strong red color in both themes', function () {
    $component = file_get_contents(resource_path('js/components/DeleteUser.vue'));

    expect($component)->toContain('text-rose-ink')
        ->and($component)->not->toContain('dark:text-red-100');
});
