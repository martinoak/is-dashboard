<?php

namespace App\Livewire\Admin\Surrogates;

use App\Enums\SurrogateStage;
use App\Models\Appointment;
use App\Models\Surrogate;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class Show extends Component
{
    public Surrogate $surrogate;

    public string $stage;

    public function mount(Surrogate $surrogate): void
    {
        $this->surrogate = $surrogate;
        $this->stage = $surrogate->stage->value;
    }

    public function updatedStage(): void
    {
        $this->validate(['stage' => ['required', Rule::enum(SurrogateStage::class)]]);

        $this->surrogate->update(['stage' => $this->stage]);
        $this->dispatch('toast', message: 'Stage updated to '.$this->surrogate->stage->label());
    }

    /**
     * @return Collection<int, Appointment>
     */
    #[Computed]
    public function appointments(): Collection
    {
        return $this->surrogate->appointments()->upcoming()->with('intendedParent')->limit(5)->get();
    }

    #[On('appointment-saved')]
    public function refreshAppointments(): void
    {
        unset($this->appointments);
    }

    public function delete(): void
    {
        $this->surrogate->delete();

        session()->flash('toast', 'Surrogate deleted');
        $this->redirectRoute('admin.surrogates.index', navigate: true);
    }

    public function render(): mixed
    {
        $this->surrogate->load(['activeJourney.intendedParent', 'interestedParents']);

        return view('livewire.admin.surrogates.show')->title($this->surrogate->displayName());
    }
}
