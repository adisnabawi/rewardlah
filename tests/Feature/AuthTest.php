<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_login_and_session_is_regenerated(): void
    {
        $user = User::factory()->create();
        $this->get(route('login'));
        $before = session()->getId();

        $this->post(route('login.verify'), ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('dashboard.index'));

        $this->assertAuthenticatedAs($user);
        $this->assertNotSame($before, session()->getId());
    }

    public function test_invalid_login_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->post(route('login.verify'), ['email' => $user->email, 'password' => 'wrong'])
            ->assertSessionHas('error');

        $this->assertGuest();
    }

    public function test_login_is_rate_limited(): void
    {
        $user = User::factory()->create();

        foreach (range(1, 5) as $i) {
            $this->post(route('login.verify'), ['email' => $user->email, 'password' => 'wrong']);
        }

        $this->post(route('login.verify'), ['email' => $user->email, 'password' => 'password'])
            ->assertStatus(429);
        $this->assertGuest();
    }

    public function test_logout_requires_post(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/logout')->assertStatus(405);
        $this->assertAuthenticated();

        $this->actingAs($user)->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_company_registration_creates_admin_with_hashed_password(): void
    {
        $this->post(route('register.store'), [
            'company_name' => 'Acme',
            'company_ssm' => '1234',
            'company_address' => 'KL',
            'name' => 'Owner',
            'email' => 'owner@example.com',
            'password' => 'secret-pass',
            'password_confirmation' => 'secret-pass',
        ])->assertRedirect(route('dashboard.index'));

        $user = User::where('email', 'owner@example.com')->firstOrFail();
        $this->assertTrue($user->isAdmin());
        $this->assertNotSame('secret-pass', $user->getRawOriginal('password'));
        $this->assertTrue(password_verify('secret-pass', $user->password));
    }

    public function test_register_page_renders_all_fields(): void
    {
        $response = $this->get(route('register'))->assertOk();

        foreach (['company_name', 'company_ssm', 'company_address', 'name', 'email', 'password', 'password_confirmation'] as $field) {
            $response->assertSee('name="'.$field.'"', false);
        }
    }

    public function test_authenticated_users_cannot_see_login(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('login'))
            ->assertRedirect(route('dashboard.index'));
    }
}
