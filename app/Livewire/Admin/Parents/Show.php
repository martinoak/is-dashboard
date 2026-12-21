<?php

namespace App\Livewire\Admin\Parents;

use App\Enums\ParentStage;
use App\Models\Appointment;
use App\Models\IntendedParent;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class Show extends Component
{
    public IntendedParent $parent;

    public string $stage;

    public function mount(IntendedParent $parent): void
    {
        $this->parent = $parent;
        $this->stage = $parent->stage->value;
    }

    public function updatedStage(): void
    {
        $this->validate(['stage' => ['required', Rule::enum(ParentStage::class)]]);

        $this->parent->update(['stage' => $this->stage]);
        $this->dispatch('toast', message: 'Stage updated to '.$this->parent->stage->label());
    }

    /**
     * @return Collection<int, Appointment>
     */
    #[Computed]
    public function appointments(): Collection
    {
        return $this->parent->appointments()->upcoming()->with('surrogate')->limit(5)->get();
    }

    #[On('appointment-saved')]
    public function refreshAppointments(): void
    {
        unset($this->appointments);
    }

    public function delete(): void
    {
        $this->parent->delete();

        session()->flash('toast', 'Intended parents deleted');
        $this->redirectRoute('admin.parents.index', navigate: true);
    }

    public function render(): mixed
    {
        $this->parent->load('activeJourney.surrogate');

        return view('livewire.admin.parents.show')->title($this->parent->displayName());
    }
}
