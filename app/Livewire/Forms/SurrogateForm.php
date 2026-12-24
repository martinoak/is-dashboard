<?php

namespace App\Livewire\Forms;

use App\Enums\SurrogateStage;
use App\Models\Surrogate;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Form;

class SurrogateForm extends Form
{
    public ?Surrogate $surrogate = null;

    public string $first_name = '';

    public string $last_name = '';

    public string $email = '';

    public string $phone = '';

    public ?string $date_of_birth = null;

    public string $city = '';

    public string $state = '';

    public ?string $bmi = null;

    public int $previous_births = 0;

    public string $stage = 'applied';

    public string $bio = '';

    public function setSurrogate(Surrogate $surrogate): void
    {
        $this->surrogate = $surrogate;

        $this->fill([
            ...$surrogate->only(['first_name', 'last_name', 'email', 'previous_births']),
            'phone' => (string) $surrogate->phone,
            'date_of_birth' => $surrogate->date_of_birth?->toDateString(),
            'city' => (string) $surrogate->city,
            'state' => (string) $surrogate->state,
            'bmi' => $surrogate->bmi,
            'stage' => $surrogate->stage->value,
            'bio' => (string) $surrogate->bio,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('surrogates', 'email')->ignore($this->surrogate), Rule::unique('users', 'email')->ignore($this->surrogate?->user_id)],
            'phone' => ['nullable', 'string', 'max:40'],
            'date_of_birth' => ['nullable', 'date', 'before:-18 years'],
            'city' => ['nullable', 'string', 'max:100'],
            'state' => ['nullable', 'string', 'max:100'],
            'bmi' => ['nullable', 'numeric', 'between:10,60'],
            'previous_births' => ['required', 'integer', 'between:0,20'],
            'stage' => ['required', Rule::enum(SurrogateStage::class)],
            'bio' => ['nullable', 'string', 'max:5000'],
        ];
    }

    /**
     * A new surrogate needs only a name and email; the questionnaire collects the rest.
     *
     * @return array{first_name: string, last_name: string, email: string}
     */
    public function validateInvitation(): array
    {
        $this->email = Str::lower(trim($this->email));

        return $this->validate([
            ...Arr::only($this->rules(), ['first_name', 'last_name']),
            'email' => ['required', 'email', 'max:255', 'unique:users,email', 'unique:surrogates,email', 'unique:intended_parents,email'],
        ]);
    }

    public function save(): Surrogate
    {
        $validated = $this->validate();
        $validated['bmi'] = $validated['bmi'] === '' ? null : $validated['bmi'];

        $this->surrogate->update($validated);

        // Until the invitation is accepted, a corrected email must reach the login too.
        $user = $this->surrogate->user;

        if ($user && ! $user->hasVerifiedEmail()) {
            $user->update(['name' => $this->surrogate->fullName(), 'email' => $this->surrogate->email]);
        }

        return $this->surrogate;
    }
}
