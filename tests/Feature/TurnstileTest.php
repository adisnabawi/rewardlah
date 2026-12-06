<?php

namespace Tests\Feature;

use App\Models\User;
use App\Rules\Turnstile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class TurnstileTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Cloudflare's published always-pass test keys.
        config([
            'services.turnstile.site_key' => '1x00000000000000000000AA',
            'services.turnstile.secret_key' => '1x0000000000000000000000000000000AA',
        ]);
    }

    public function test_widget_is_rendered_on_auth_forms(): void
    {
        foreach (['login', 'register', 'password.request'] as $route) {
            $this->get(route($route))
                ->assertOk()
                ->assertSee('class="cf-turnstile"', false)
                ->assertSee('data-sitekey="1x00000000000000000000AA"', false)
                ->assertSee('challenges.cloudflare.com/turnstile/v0/api.js', false);
        }
    }

    public function test_widget_is_hidden_when_not_configured(): void
    {
        config(['services.turnstile.site_key' => null, 'services.turnstile.secret_key' => null]);

        $this->get(route('login'))->assertDontSee('cf-turnstile', false);
    }

    public function test_login_requires_token(): void
    {
        Http::fake();
        $user = User::factory()->create();

        $this->post(route('login.verify'), ['email' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors('cf-turnstile-response');

        $this->assertGuest();
        Http::assertNothingSent();
    }

    public function test_login_succeeds_with_valid_token(): void
    {
        Http::fake([Turnstile::VERIFY_URL => Http::response(['success' => true])]);
        $user = User::factory()->create();

        $this->post(route('login.verify'), [
            'email' => $user->email,
            'password' => 'password',
            'cf-turnstile-response' => 'XXXX.DUMMY.TOKEN',
        ])->assertRedirect(route('dashboard.index'));

        $this->assertAuthenticatedAs($user);
        Http::assertSent(fn (Request $request) => $request->url() === Turnstile::VERIFY_URL
            && $request['secret'] === '1x0000000000000000000000000000000AA'
            && $request['response'] === 'XXXX.DUMMY.TOKEN');
    }

    public function test_failed_verification_blocks_login(): void
    {
        Http::fake([Turnstile::VERIFY_URL => Http::response(['success' => false, 'error-codes' => ['invalid-input-response']])]);
        $user = User::factory()->create();

        $this->post(route('login.verify'), [
            'email' => $user->email,
            'password' => 'password',
            'cf-turnstile-response' => 'bad',
        ])->assertSessionHasErrors('cf-turnstile-response');

        $this->assertGuest();
    }

    public function test_cloudflare_outage_fails_closed(): void
    {
        Http::fake([Turnstile::VERIFY_URL => Http::response('error', 500)]);

        $this->post(route('register.store'), [
            'company_name' => 'Acme', 'company_ssm' => '1', 'company_address' => 'KL',
            'name' => 'Owner', 'email' => 'owner@example.com',
            'password' => 'secret-pass', 'password_confirmation' => 'secret-pass',
            'cf-turnstile-response' => 'token',
        ])->assertSessionHasErrors('cf-turnstile-response');

        $this->assertDatabaseMissing('users', ['email' => 'owner@example.com']);
    }

    public function test_forgot_password_requires_token(): void
    {
        Http::fake();

        $this->post(route('password.email'), ['email' => 'someone@example.com'])
            ->assertSessionHasErrors('cf-turnstile-response');
    }
}
