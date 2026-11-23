<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_login_page()
    {
        $response = $this->get(route('dashboard'));
        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_users_are_redirected_to_their_role_dashboard()
    {
        $adopter = User::factory()->create();
        $this->actingAs($adopter)
            ->get(route('dashboard'))
            ->assertRedirect(route('adoptions.index'));

        $staff = User::factory()->staff()->create();
        $this->actingAs($staff)
            ->get(route('dashboard'))
            ->assertRedirect(route('admin.dashboard'));
    }
}
