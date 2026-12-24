<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;

/**
 * First visit from an invitation email: the surrogate chooses a password.
 * The link stops working once the email address is verified.
 */
#[Layout('layouts::guest')]
#[Title('Welcome')]
class AcceptInvitation extends Component
{
    #[Locked]
    public int $userId;

    public string $password = '';

    public string $password_confirmation = '';

    public function mount(User $user): void
    {
        abort_unless($user->isSurrogate(), 404);

        $this->userId = $user->id;

        if ($user->hasVerifiedEmail()) {
            session()->flash('toast', 'You already have a password — please sign in');
            $this->redirectRoute('login');
        }
    }

    public function accept(): void
    {
        $this->validate(['password' => ['required', 'string', 'confirmed', Password::defaults()]]);

        $user = User::findOrFail($this->userId);

        abort_if($user->hasVerifiedEmail(), 403);

        $user->forceFill([
            'password' => $this->password,
            'email_verified_at' => now(),
            'remember_token' => Str::random(60),
        ])->save();

        Auth::login($user);
        session()->regenerate();

        $this->redirectRoute('portal.questionnaire');
    }
}
