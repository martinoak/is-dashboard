<?php

namespace Tests\Feature;

use App\Models\Surrogate;
use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

/**
 * Email verification, the security page and the default, switched-off state of two-factor sign-in.
 */
class AccountSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_unverified_users_cannot_use_the_portal_until_they_follow_the_link(): void
    {
        Notification::fake();
        $user = Surrogate::factory()->withPortalAccount()->create()->user;
        $user->forceFill(['email_verified_at' => null])->save();

        $this->actingAs($user)->get(route('portal.questionnaire'))->assertRedirect(route('verification.notice'));
        $this->post(route('verification.send'));
        Notification::assertSentTo($user, VerifyEmail::class);

        $this->get(URL::temporarySignedRoute('verification.verify', now()->addHour(), ['id' => $user->id, 'hash' => sha1($user->email)]));

        $this->assertTrue($user->fresh()->hasVerifiedEmail());
    }

    public function test_the_security_page_opens_without_asking_for_the_password_again(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('security'))
            ->assertOk()
            ->assertSee('Update password');
    }

    public function test_two_factor_and_passkeys_are_absent_while_switched_off(): void
    {
        $this->get('/login')->assertOk()->assertDontSee('passkey');

        $this->actingAs(User::factory()->create())
            ->get(route('security'))
            ->assertDontSee('Two-factor')
            ->assertDontSee('Passkeys');

        $this->post('/user/two-factor-authentication')->assertNotFound();
        $this->get(route('admin.dashboard'))->assertOk();
    }
}
