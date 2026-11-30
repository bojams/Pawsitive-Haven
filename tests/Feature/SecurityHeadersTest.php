<?php

test('responses carry the security headers', function () {
    $response = $this->get(route('about'));

    $response->assertOk()
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
        ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin')
        ->assertHeader('Permissions-Policy', 'geolocation=(), microphone=(), camera=()');

    expect($response->headers->get('Content-Security-Policy'))
        ->toContain("default-src 'self'")
        ->toContain("script-src 'self'")
        ->toContain("style-src 'self' 'unsafe-inline'");
});

test('strict transport security is only sent over https', function () {
    $this->get(route('about'))->assertHeaderMissing('Strict-Transport-Security');

    $this->get('https://localhost'.route('about', absolute: false))
        ->assertHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains; preload');
});
