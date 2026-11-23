<?php

namespace Tests\Feature\Auth;

use Laravel\Fortify\Features;
use Tests\TestCase;

class EmailVerificationDisabledTest extends TestCase
{
    public function test_email_verification_is_disabled_by_design(): void
    {
        $this->assertFalse(
            Features::enabled(Features::emailVerification()),
            'Verifikasi email sengaja dimatikan sesuai SRS (FR-001).',
        );
    }
}
