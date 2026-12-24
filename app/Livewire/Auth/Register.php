<?php

namespace App\Livewire\Auth;

use App\Actions\RegisterClient;
use App\Enums\UserRole;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts::guest')]
#[Title('Get started')]
class Register extends Component
{
    #[Url(as: 'as')]
    public string $role = 'surrogate';

    public string $first_name = '';

    public string $last_name = '';

    public string $email = '';

    public string $phone = '';

    public string $password = '';

    public string $password_confirmation = '';

    /**
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        return [
            'role' => ['required', Rule::in([UserRole::Surrogate->value, UserRole::Parent->value])],
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email', 'unique:surrogates,email', 'unique:intended_parents,email'],
            'phone' => ['nullable', 'string', 'max:40'],
            'password' => ['required', 'string', 'confirmed', Password::defaults()],
        ];
    }

    public function register(RegisterClient $registerClient): void
    {
        $validated = $this->validate();

        $user = $registerClient->handle(UserRole::from($validated['role']), $validated);

        Auth::login($user);
        session()->regenerate();

        $this->redirectRoute($user->isSurrogate() ? 'portal.questionnaire' : 'portal.dashboard', navigate: true);
    }
}
