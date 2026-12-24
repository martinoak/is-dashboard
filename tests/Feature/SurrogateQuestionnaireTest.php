<?php

namespace Tests\Feature;

use App\Livewire\Auth\Register;
use App\Livewire\Portal\Questionnaire;
use App\Mail\SurrogateWelcomeMail;
use App\Models\IntendedParent;
use App\Models\Surrogate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use Tests\TestCase;

class SurrogateQuestionnaireTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_new_surrogate_is_emailed_the_questionnaire_and_sent_to_it(): void
    {
        Mail::fake();

        $this->register('surrogate')->assertRedirect(route('portal.questionnaire'));

        Mail::assertSent(SurrogateWelcomeMail::class, function (SurrogateWelcomeMail $mail): bool {
            $mail->assertSeeInHtml(route('portal.questionnaire'));

            return $mail->hasTo('nina@example.com');
        });
    }

    public function test_intended_parents_are_not_sent_the_questionnaire(): void
    {
        Mail::fake();

        $this->register('parent')->assertRedirect(route('portal.dashboard'));

        Mail::assertNothingSent();
    }

    public function test_a_surrogate_can_submit_answers_which_are_stored_encrypted(): void
    {
        $surrogate = Surrogate::factory()->withPortalAccount()->create();
        $this->actingAs($surrogate->user);

        $this->filledQuestionnaire()
            ->set('answers.smokes', 'Other')
            ->set('other.smokes', 'Quit last year')
            ->call('submit')
            ->assertHasNoErrors()
            ->assertSee('Questionnaire sent on');

        $surrogate->refresh();
        $this->assertNotNull($surrogate->questionnaire_submitted_at);
        $this->assertSame('Other: Quit last year', $surrogate->questionnaire['smokes']);
        $this->assertSame(['Google', 'Friend'], $surrogate->questionnaire['referral_sources']);
        $this->assertStringNotContainsString('Quit last year', DB::table('surrogates')->value('questionnaire'));
    }

    public function test_required_answers_and_explanations_are_enforced(): void
    {
        $this->actingAs(Surrogate::factory()->withPortalAccount()->create()->user);

        Livewire::test(Questionnaire::class)
            ->set('answers.smokes', 'Other')
            ->set('answers.age', '17')
            ->call('submit')
            ->assertHasErrors(['answers.height' => 'required', 'answers.age' => 'between', 'other.smokes' => 'required_if', 'answers.referral_sources' => 'required']);
    }

    public function test_a_submitted_questionnaire_cannot_be_overwritten(): void
    {
        $surrogate = Surrogate::factory()->withPortalAccount()->create();
        $this->actingAs($surrogate->user);

        $this->filledQuestionnaire()
            ->call('submit')
            ->set('answers.weight', '200 lb')
            ->call('submit');

        $this->assertSame('140 lb', $surrogate->refresh()->questionnaire['weight']);
    }

    public function test_only_surrogates_can_open_the_questionnaire(): void
    {
        $this->get(route('portal.questionnaire'))->assertRedirect(route('login'));

        $this->actingAs(IntendedParent::factory()->withPortalAccount()->create()->user)
            ->get(route('portal.questionnaire'))->assertForbidden();
    }

    public function test_the_agency_sees_the_answers_on_the_surrogate_page(): void
    {
        $surrogate = Surrogate::factory()->create([
            'questionnaire' => ['height' => '5 ft 6 in', 'referral_sources' => ['Google', 'Friend']],
            'questionnaire_submitted_at' => now(),
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('admin.surrogates.show', $surrogate))
            ->assertOk()
            ->assertSeeInOrder(['Height', '5 ft 6 in', 'Google, Friend']);
    }

    private function register(string $role): Testable
    {
        return Livewire::test(Register::class)
            ->set('role', $role)
            ->set('first_name', 'Nina')
            ->set('last_name', 'Park')
            ->set('email', 'nina@example.com')
            ->set('password', 'secret-password')
            ->set('password_confirmation', 'secret-password')
            ->call('register');
    }

    private function filledQuestionnaire(): Testable
    {
        $component = Livewire::test(Questionnaire::class)
            ->set('answers.location', 'Austin, TX')
            ->set('answers.cellphone', '555-0100')
            ->set('answers.age', '29')
            ->set('answers.height', '5 ft 6 in')
            ->set('answers.weight', '140 lb')
            ->set('answers.referral_sources', ['Google', 'Friend']);

        foreach (['us_resident', 'has_children', 'smokes', 'drug_free', 'took_medications', 'employed', 'health_insurance', 'government_support'] as $key) {
            $component->set("answers.{$key}", 'Yes');
        }

        return $component;
    }
}
