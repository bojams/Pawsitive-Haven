<?php

test('delete account warning is placed before the profile form', function () {
    $profile = file_get_contents(resource_path('js/pages/settings/Profile.vue'));

    expect(strpos($profile, '<DeleteUser />'))->toBeLessThan(
        strpos($profile, 'Update your name and email address'),
    );
});
