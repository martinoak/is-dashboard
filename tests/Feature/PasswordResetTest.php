<?php

namespace Tests\Feature;

use App\Livewire\Auth\ForgotPassword;
use App\Livewire\Auth\ResetPassword;
use App\Mail\ResetPasswordMail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Livewire\Livewire;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_password_reset_pages_render(): void
    {
        $this->get(route('login'))->assertOk()->assertSee(route('password.request'));
        $this->get(route('password.request'))->assertOk()->assertSee('Forgot your password?');
        $this->get(route('password.reset', ['token' => 'abc', 'email' => 'ava@example.com']))
            ->assertOk()
            ->assertSee('Choose a new password')
            ->assertSee('ava@example.com');
    }

    public function test_requesting_a_link_sends_the_markdown_mailable(): void
    {
        Mail::fake();
        $user = User::factory()->create();

        Livewire::test(ForgotPassword::class)
            ->set('email', $user->email)
            ->call('sendResetLink')
            ->assertHasNoErrors()
            ->assertSet('linkRequested', true)
            ->assertSee('Check your inbox');

        Mail::assertSent(ResetPasswordMail::class, fn (ResetPasswordMail $mail): bool => $mail->hasTo($user->email)
            && str_starts_with($mail->resetUrl(), url('/reset-password/'))
        );
    }

    public function test_unknown_emails_get_the_same_answer_and_no_mail(): void
    {
        Mail::fake();

        Livewire::test(ForgotPassword::class)
            ->set('email', 'nobody@example.com')
            ->call('sendResetLink')
            ->assertHasNoErrors()
            ->assertSee('Check your inbox');

        Mail::assertNothingSent();
    }

    public function test_the_mail_contains_a_working_reset_link(): void
    {
        $user = User::factory()->create(['name' => 'Monika Novak']);

        $mail = new ResetPasswordMail($user, 'secret-token');

        $mail->assertHasSubject('Reset your '.config('app.name').' password');
        $mail->assertSeeInHtml('Hi Monika,');
        $mail->assertSeeInHtml(e(route('password.reset', ['token' => 'secret-token', 'email' => $user->email])), escape: false);
        $mail->assertSeeInHtml('images/logo.png');
        $mail->assertSeeInText('Choose a new password');
    }

    public function test_a_valid_token_sets_the_new_password(): void
    {
        $user = User::factory()->create();
        $token = Password::createToken($user);

        Livewire::test(ResetPassword::class, ['token' => $token])
            ->set('email', $user->email)
            ->set('password', 'a-brand-new-password')
            ->set('password_confirmation', 'a-brand-new-password')
            ->call('resetPassword')
            ->assertHasNoErrors()
            ->assertRedirect(route('login'));

        $this->assertTrue(Hash::check('a-brand-new-password', $user->fresh()->password));
        $this->assertDatabaseMissing('password_reset_tokens', ['email' => $user->email]);
    }

    public function test_an_invalid_token_is_rejected(): void
    {
        $user = User::factory()->create();

        Livewire::test(ResetPassword::class, ['token' => 'not-a-real-token'])
            ->set('email', $user->email)
            ->set('password', 'a-brand-new-password')
            ->set('password_confirmation', 'a-brand-new-password')
            ->call('resetPassword')
            ->assertHasErrors('email');

        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }
}
