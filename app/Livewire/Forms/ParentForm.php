<?php

namespace App\Livewire\Forms;

use App\Enums\ParentStage;
use App\Models\IntendedParent;
use Illuminate\Validation\Rule;
use Livewire\Form;

class ParentForm extends Form
{
    public ?IntendedParent $parent = null;

    public string $first_name = '';

    public string $last_name = '';

    public string $partner_name = '';

    public string $email = '';

    public string $phone = '';

    public string $city = '';

    public string $country = '';

    public bool $embryos_ready = false;

    public string $stage = 'inquiry';

    public string $bio = '';

    public function setParent(IntendedParent $parent): void
    {
        $this->parent = $parent;

        $this->fill([
            ...$parent->only(['first_name', 'last_name', 'email', 'embryos_ready']),
            'partner_name' => (string) $parent->partner_name,
            'phone' => (string) $parent->phone,
            'city' => (string) $parent->city,
            'country' => (string) $parent->country,
            'stage' => $parent->stage->value,
            'bio' => (string) $parent->bio,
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
            'partner_name' => ['nullable', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('intended_parents', 'email')->ignore($this->parent)],
            'phone' => ['nullable', 'string', 'max:40'],
            'city' => ['nullable', 'string', 'max:100'],
            'country' => ['nullable', 'string', 'max:100'],
            'embryos_ready' => ['boolean'],
            'stage' => ['required', Rule::enum(ParentStage::class)],
            'bio' => ['nullable', 'string', 'max:5000'],
        ];
    }

    public function save(): IntendedParent
    {
        $validated = $this->validate();

        if ($this->parent) {
            $this->parent->update($validated);

            return $this->parent;
        }

        return IntendedParent::create($validated);
    }
}
