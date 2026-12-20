<?php

namespace Tests\Feature\Settings;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AppearanceSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_update_theme_preference(): void
    {
        $response = $this->patchJson(route('theme.update'), ['theme' => 'dark']);

        $response->assertUnauthorized();
    }

    public function test_authenticated_user_can_set_theme_to_dark(): void
    {
        $user = User::factory()->create(['theme' => null]);

        $response = $this->actingAs($user)->patchJson(route('theme.update'), ['theme' => 'dark']);

        $response->assertOk();
        $this->assertSame('dark', $user->refresh()->theme);
    }

    public function test_authenticated_user_can_set_theme_to_light(): void
    {
        $user = User::factory()->create(['theme' => 'dark']);

        $response = $this->actingAs($user)->patchJson(route('theme.update'), ['theme' => 'light']);

        $response->assertOk();
        $this->assertSame('light', $user->refresh()->theme);
    }

    public function test_authenticated_user_can_set_theme_to_system(): void
    {
        $user = User::factory()->create(['theme' => 'dark']);

        $response = $this->actingAs($user)->patchJson(route('theme.update'), ['theme' => 'system']);

        $response->assertOk();
        // 'system' means follow OS; stored as null
        $this->assertNull($user->refresh()->theme);
    }

    public function test_invalid_theme_value_is_rejected(): void
    {
        $user = User::factory()->create(['theme' => null]);

        $response = $this->actingAs($user)->patchJson(route('theme.update'), ['theme' => 'invalid']);

        $response->assertStatus(422);
        $this->assertNull($user->refresh()->theme);
    }

    public function test_payload_with_extra_fields_does_not_change_other_users_or_unrelated_columns(): void
    {
        $user = User::factory()->create(['theme' => null, 'name' => 'Alice']);
        $other = User::factory()->create(['theme' => 'dark', 'name' => 'Bob']);

        $response = $this->actingAs($user)->patchJson(route('theme.update'), [
            'theme' => 'light',
            'user_id' => $other->id,
            'role' => 'admin',
            'name' => 'Hacked',
        ]);

        $response->assertOk();
        $user->refresh();
        $other->refresh();
        $this->assertSame('light', $user->theme);
        $this->assertSame('Alice', $user->name);
        $this->assertSame('dark', $other->theme);
        $this->assertSame('Bob', $other->name);
    }

    public function test_authenticated_user_with_system_theme_ignores_appearance_cookie(): void
    {
        $user = User::factory()->create(['theme' => null]);

        $response = $this->actingAs($user)
            ->withUnencryptedCookie('appearance', 'dark')
            ->get(route('catalog.index'));

        $response->assertOk();
        $response->assertSee('data-appearance="system"', false);
        $response->assertSee('data-appearance-source="user"', false);
    }

    public function test_authenticated_user_with_dark_theme_overrides_appearance_cookie(): void
    {
        $user = User::factory()->create(['theme' => 'dark']);

        $response = $this->actingAs($user)
            ->withUnencryptedCookie('appearance', 'light')
            ->get(route('catalog.index'));

        $response->assertOk();
        $response->assertSee('data-appearance="dark"', false);
        $response->assertSee('data-appearance-source="user"', false);
    }

    public function test_guest_respects_appearance_cookie(): void
    {
        $cookieResponse = $this->withUnencryptedCookie('appearance', 'dark')
            ->get(route('catalog.index'));

        $cookieResponse->assertOk();
        $cookieResponse->assertSee('data-appearance="dark"', false);
        $cookieResponse->assertSee('data-appearance-source="guest"', false);
    }

    public function test_guest_defaults_to_system_without_appearance_cookie(): void
    {
        $defaultResponse = $this->get(route('catalog.index'));

        $defaultResponse->assertOk();
        $defaultResponse->assertSee('data-appearance="system"', false);
        $defaultResponse->assertSee('data-appearance-source="guest"', false);
    }
}
