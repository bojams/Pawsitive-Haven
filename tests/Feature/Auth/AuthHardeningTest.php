<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Notifications\ShelterInvitation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AuthHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_cannot_set_their_own_account_status_to_pending(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->patch(route('admin.users.update', $admin), [
            'role' => 'admin',
            'account_status' => 'pending',
        ]);

        $response->assertSessionHas('error');
        $this->assertSame('active', $admin->fresh()->account_status);
    }

    public function test_resending_an_invitation_sends_a_notification_to_the_pending_user(): void
    {
        Notification::fake();

        $admin = User::factory()->admin()->create();
        $pending = User::factory()->staff()->create(['account_status' => 'pending']);

        $this->actingAs($admin)
            ->post(route('admin.users.resend', $pending))
            ->assertSessionHas('success');

        Notification::assertSentTo($pending, ShelterInvitation::class);
    }

    public function test_changing_password_rejects_a_session_that_still_holds_the_old_password(): void
    {
        $user = User::factory()->create();
        $oldSessionHash = Auth::guard('web')->hashPasswordForCookie($user->getAuthPassword());

        $this->actingAs($user)
            ->withSession(['password_hash_web' => $oldSessionHash])
            ->put(route('user-password.update'), [
                'current_password' => 'password',
                'password' => 'a-new-password-123',
                'password_confirmation' => 'a-new-password-123',
            ])
            ->assertSessionHasNoErrors();

        $this->assertNotSame($oldSessionHash, session('password_hash_web'));

        $this->withSession(['password_hash_web' => $oldSessionHash])
            ->get(route('dashboard'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_user_without_a_role_gets_forbidden_instead_of_a_server_error(): void
    {
        $user = User::factory()->create();
        $user->role = null;

        $this->actingAs($user)
            ->get(route('admin.dashboard'))
            ->assertForbidden();
    }
}
