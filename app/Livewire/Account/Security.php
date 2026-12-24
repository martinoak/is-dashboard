<?php

namespace App\Livewire\Account;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Actions\ConfirmTwoFactorAuthentication;
use Laravel\Fortify\Actions\DisableTwoFactorAuthentication;
use Laravel\Fortify\Actions\EnableTwoFactorAuthentication;
use Laravel\Fortify\Actions\GenerateNewRecoveryCodes;
use Laravel\Fortify\Features;
use Laravel\Passkeys\Actions\DeletePasskey;
use Laravel\Passkeys\Passkey;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

/**
 * Password, two-factor authentication and passkeys, for every role.
 */
#[Title('Security')]
class Security extends Component
{
    public string $current_password = '';

    public string $password = '';

    public string $password_confirmation = '';

    public string $code = '';

    public bool $showRecoveryCodes = false;

    public function updatePassword(): void
    {
        $validated = $this->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        Auth::user()->update(['password' => $validated['password']]);

        $this->reset('current_password', 'password', 'password_confirmation');
        $this->dispatch('toast', message: 'Password updated');
    }

    public function enableTwoFactor(EnableTwoFactorAuthentication $enable): void
    {
        abort_unless(Features::canManageTwoFactorAuthentication(), 404);

        $enable(Auth::user());
    }

    public function confirmTwoFactor(ConfirmTwoFactorAuthentication $confirm): void
    {
        abort_unless(Features::canManageTwoFactorAuthentication(), 404);

        $this->validate(['code' => ['required', 'string']]);

        try {
            $confirm(Auth::user(), $this->code);
        } catch (ValidationException) {
            $this->addError('code', 'That code is not right. Try the newest one in your app.');

            return;
        }

        $this->reset('code');
        $this->showRecoveryCodes = true;
        $this->dispatch('toast', message: 'Two-factor authentication is on');
    }

    public function disableTwoFactor(DisableTwoFactorAuthentication $disable): void
    {
        abort_unless(Features::canManageTwoFactorAuthentication(), 404);

        $disable(Auth::user());

        $this->reset('code', 'showRecoveryCodes');
    }

    public function regenerateRecoveryCodes(GenerateNewRecoveryCodes $generate): void
    {
        abort_unless(Features::canManageTwoFactorAuthentication(), 404);

        $generate(Auth::user());

        $this->showRecoveryCodes = true;
    }

    /**
     * @return Collection<int, Passkey>
     */
    #[Computed]
    public function passkeys(): Collection
    {
        return Auth::user()->passkeys()->latest()->get();
    }

    public function deletePasskey(int $passkeyId, DeletePasskey $delete): void
    {
        abort_unless(Features::canManagePasskeys(), 404);

        $delete(Auth::user(), Auth::user()->passkeys()->findOrFail($passkeyId));

        unset($this->passkeys);
    }
}
