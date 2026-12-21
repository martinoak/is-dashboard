<?php

namespace App\Livewire\Portal;

use App\Models\IntendedParent;
use App\Models\Surrogate;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

/**
 * Lets clients keep their own contact details and bio up to date.
 * Pipeline fields (stage, medical data, email) stay with the agency.
 */
#[Title('My profile')]
class Profile extends Component
{
    public string $phone = '';

    public string $city = '';

    public string $region = '';

    public string $partner_name = '';

    public string $bio = '';

    public string $current_password = '';

    public string $password = '';

    public string $password_confirmation = '';

    public function mount(): void
    {
        $profile = $this->profile;

        $this->fill([
            'phone' => (string) $profile->phone,
            'city' => (string) $profile->city,
            'region' => (string) ($profile instanceof Surrogate ? $profile->state : $profile->country),
            'partner_name' => (string) ($profile instanceof IntendedParent ? $profile->partner_name : ''),
            'bio' => (string) $profile->bio,
        ]);
    }

    #[Computed]
    public function profile(): Surrogate|IntendedParent
    {
        $profile = auth()->user()->profile();

        abort_if($profile === null, 404);

        return $profile;
    }

    public function save(): void
    {
        $validated = $this->validate([
            'phone' => ['nullable', 'string', 'max:40'],
            'city' => ['nullable', 'string', 'max:100'],
            'region' => ['nullable', 'string', 'max:100'],
            'partner_name' => ['nullable', 'string', 'max:100'],
            'bio' => ['nullable', 'string', 'max:5000'],
        ]);

        $profile = $this->profile;
        $isSurrogate = $profile instanceof Surrogate;

        DB::transaction(function () use ($profile, $validated, $isSurrogate): void {
            $profile->update([
                'phone' => $validated['phone'] ?: null,
                'city' => $validated['city'] ?: null,
                $isSurrogate ? 'state' : 'country' => $validated['region'] ?: null,
                'bio' => $validated['bio'] ?: null,
                ...($isSurrogate ? [] : ['partner_name' => $validated['partner_name'] ?: null]),
            ]);

            auth()->user()->update(['phone' => $validated['phone'] ?: null]);
        });

        $this->dispatch('toast', message: 'Profile saved');
    }

    public function updatePassword(): void
    {
        $validated = $this->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        auth()->user()->update(['password' => $validated['password']]);

        $this->reset('current_password', 'password', 'password_confirmation');
        $this->dispatch('toast', message: 'Password updated');
    }
}
