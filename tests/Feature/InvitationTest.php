<?php

namespace Tests\Feature;

use App\Livewire\Admin\Surrogates\Edit;
use App\Livewire\Auth\AcceptInvitation;
use App\Mail\SurrogateInvitationMail;
use App\Models\Surrogate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Tests\TestCase;

class InvitationTest extends TestCase
{
    use RefreshDatabase;

    public function test_adding_a_surrogate_needs_only_name_and_email_and_sends_an_invitation(): void
    {
        Mail::fake();

        Livewire::actingAs(User::factory()->create())
            ->test(Edit::class)
            ->assertDontSee('Date of birth')
            ->set('form.first_name', 'Nina')
            ->set('form.last_name', 'Park')
            ->set('form.email', 'Nina@example.com')
            ->call('save')
            ->assertHasNoErrors();

        $surrogate = Surrogate::sole();
        $this->assertSame('nina@example.com', $surrogate->user->email);
        $this->assertFalse($surrogate->user->hasVerifiedEmail());
        Mail::assertSent(SurrogateInvitationMail::class, fn (SurrogateInvitationMail $mail): bool => $mail->hasTo('nina@example.com'));
    }

    public function test_the_invitation_sets_a_password_and_leads_to_the_questionnaire_once(): void
    {
        $user = $this->invitedSurrogate();
        $url = (new SurrogateInvitationMail($user))->invitationUrl();

        $this->get($url)->assertOk()->assertSee('Choose a password');

        Livewire::test(AcceptInvitation::class, ['user' => $user])
            ->set('password', 'a-brand-new-password')
            ->set('password_confirmation', 'a-brand-new-password')
            ->call('accept')
            ->assertRedirect(route('portal.questionnaire'));

        $this->assertAuthenticatedAs($user);
        $this->assertTrue($user->fresh()->hasVerifiedEmail());
        $this->assertTrue(Hash::check('a-brand-new-password', $user->fresh()->password));

        auth()->logout();
        $this->get($url)->assertRedirect(route('login'));
    }

    public function test_an_altered_or_expired_invitation_link_is_refused(): void
    {
        $user = $this->invitedSurrogate();
        $url = (new SurrogateInvitationMail($user))->invitationUrl();

        $this->get(route('invitation.accept', $user))->assertForbidden();

        $this->travel(SurrogateInvitationMail::VALID_DAYS + 1)->days();
        $this->get($url)->assertForbidden();
    }

    private function invitedSurrogate(): User
    {
        $surrogate = Surrogate::factory()->withPortalAccount()->create();
        $surrogate->user->forceFill(['email_verified_at' => null])->save();

        return $surrogate->user;
    }
}
