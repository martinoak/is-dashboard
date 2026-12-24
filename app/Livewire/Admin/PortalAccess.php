<?php

namespace App\Livewire\Admin;

use App\Actions\InviteSurrogate;
use App\Enums\UserRole;
use App\Models\IntendedParent;
use App\Models\Surrogate;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Component;

/**
 * Shows whether a client can sign in to the portal and lets the agency create their login.
 */
class PortalAccess extends Component
{
    #[Locked]
    public string $profileType;

    #[Locked]
    public int $profileId;

    public bool $showForm = false;

    public string $password = '';

    #[Computed]
    public function profile(): Surrogate|IntendedParent
    {
        /** @var class-string<Surrogate|IntendedParent> $model */
        $model = Relation::getMorphedModel($this->profileType);

        return $model::with('user')->findOrFail($this->profileId);
    }

    public function openForm(): void
    {
        $this->password = Str::password(12, symbols: false);
        $this->showForm = true;
    }

    public function resendInvitation(InviteSurrogate $invite): void
    {
        $user = $this->profile->user;

        if (! $user?->isSurrogate() || $user->hasVerifiedEmail()) {
            return;
        }

        $this->dispatch('toast', message: $invite->send($user) ? 'Invitation sent' : 'The email could not be sent');
    }

    public function grant(): void
    {
        $profile = $this->profile;

        $this->validate([
            'password' => ['required', Password::defaults()],
        ]);

        if ($profile->hasPortalAccess()) {
            return;
        }

        if (User::where('email', $profile->email)->exists()) {
            $this->addError('password', 'A user with this email already exists.');

            return;
        }

        DB::transaction(function () use ($profile): void {
            $user = User::create([
                'name' => $profile->fullName(),
                'email' => $profile->email,
                'phone' => $profile->phone,
                'password' => $this->password,
                'role' => $profile instanceof Surrogate ? UserRole::Surrogate : UserRole::Parent,
            ]);

            // The agency hands this login over itself, so no verification email is needed.
            $user->forceFill(['email_verified_at' => now()])->save();

            $profile->user()->associate($user)->save();
        });

        $this->reset('showForm', 'password');
        unset($this->profile);
        $this->dispatch('toast', message: 'Portal access granted');
    }
}
