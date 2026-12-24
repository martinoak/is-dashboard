<?php

namespace Tests\Feature;

use App\Models\Surrogate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PragmaRX\Google2FA\Google2FA;
use Tests\TestCase;

/**
 * Behaviour with AUTH_TWO_FACTOR_ENABLED=true.
 */
class TwoFactorTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        // Routes are registered at boot, so the switch has to be set before the application starts.
        // phpunit.xml defines the variable, which stops .env from overwriting this value.
        $_ENV['AUTH_TWO_FACTOR_ENABLED'] = $_SERVER['AUTH_TWO_FACTOR_ENABLED'] = 'true';

        parent::setUp();
    }

    protected function tearDown(): void
    {
        $_ENV['AUTH_TWO_FACTOR_ENABLED'] = $_SERVER['AUTH_TWO_FACTOR_ENABLED'] = 'false';

        parent::tearDown();
    }

    public function test_agency_staff_must_set_up_two_factor_but_clients_need_not(): void
    {
        $this->actingAs(User::factory()->create())->get(route('admin.dashboard'))->assertRedirect(route('security'));

        $this->actingAs(Surrogate::factory()->withPortalAccount()->create()->user)
            ->get(route('portal.dashboard'))
            ->assertOk();
    }

    public function test_an_enrolled_user_must_enter_a_code_to_sign_in(): void
    {
        $google2fa = new Google2FA;
        $secret = $google2fa->generateSecretKey();
        $user = User::factory()->create();
        $user->forceFill([
            'two_factor_secret' => encrypt($secret),
            'two_factor_recovery_codes' => encrypt(json_encode(['recovery-one'])),
            'two_factor_confirmed_at' => now(),
        ])->save();

        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('two-factor.login'));
        $this->assertGuest();
        $this->get(route('two-factor.login'))->assertOk()->assertSee('Two-factor code');

        $this->post(route('two-factor.login.store'), ['code' => $google2fa->getCurrentOtp($secret)]);

        $this->assertAuthenticatedAs($user);
    }

    public function test_the_security_page_and_sign_in_offer_two_factor_and_passkeys(): void
    {
        $this->get(route('login'))->assertSee('Sign in with a passkey');

        $this->actingAs(User::factory()->create())
            ->get(route('security'))
            ->assertOk()
            ->assertSee('Two-factor authentication')
            ->assertSee('Passkeys');
    }
}
