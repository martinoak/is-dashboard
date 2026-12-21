<?php

namespace Tests\Feature;

use App\Enums\ParentStage;
use App\Enums\SurrogateStage;
use App\Enums\UserRole;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Models\Surrogate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_surrogate_sign_up_creates_an_applied_profile_and_a_review_task(): void
    {
        Livewire::test(Register::class)
            ->set('role', 'surrogate')
            ->set('first_name', 'Nina')
            ->set('last_name', 'Park')
            ->set('email', 'nina@example.com')
            ->set('password', 'secret-password')
            ->set('password_confirmation', 'secret-password')
            ->call('register')
            ->assertHasNoErrors()
            ->assertRedirect(route('portal.dashboard'));

        $user = User::where('email', 'nina@example.com')->firstOrFail();
        $this->assertAuthenticatedAs($user);
        $this->assertSame(UserRole::Surrogate, $user->role);
        $this->assertSame(SurrogateStage::Applied, $user->surrogate->stage);
        $this->assertSame('Review new surrogate application from Nina', $user->surrogate->tasks()->sole()->title);
    }

    public function test_parent_sign_up_starts_at_inquiry(): void
    {
        Livewire::test(Register::class)
            ->set('role', 'parent')
            ->set('first_name', 'Leo')
            ->set('last_name', 'Grant')
            ->set('email', 'leo@example.com')
            ->set('password', 'secret-password')
            ->set('password_confirmation', 'secret-password')
            ->call('register')
            ->assertHasNoErrors();

        $this->assertSame(ParentStage::Inquiry, User::where('email', 'leo@example.com')->sole()->intendedParent->stage);
    }

    public function test_sign_up_cannot_choose_the_admin_role_or_reuse_an_email(): void
    {
        Surrogate::factory()->create(['email' => 'taken@example.com']);

        Livewire::test(Register::class)
            ->set('role', 'admin')
            ->set('email', 'taken@example.com')
            ->call('register')
            ->assertHasErrors(['role' => 'in', 'email' => 'unique']);

        $this->assertGuest();
    }

    public function test_login_sends_users_to_their_home(): void
    {
        $surrogate = Surrogate::factory()->withPortalAccount()->create();

        Livewire::test(Login::class)
            ->set('email', $surrogate->email)
            ->set('password', 'password')
            ->call('login')
            ->assertRedirect(route('portal.dashboard'));

        $this->assertAuthenticatedAs($surrogate->user);
    }

    public function test_login_rejects_a_wrong_password(): void
    {
        $user = User::factory()->create();

        Livewire::test(Login::class)
            ->set('email', $user->email)
            ->set('password', 'wrong')
            ->call('login')
            ->assertHasErrors('email');

        $this->assertGuest();
    }
}
