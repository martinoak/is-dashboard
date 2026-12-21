<?php

namespace App\Livewire\Admin\Journeys;

use App\Enums\JourneyStatus;
use App\Models\Appointment;
use App\Models\Journey;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class Show extends Component
{
    public Journey $journey;

    public string $clinic = '';

    public ?string $transferOn = null;

    public ?string $dueOn = null;

    public function mount(Journey $journey): void
    {
        $this->journey = $journey;
        $this->clinic = (string) $journey->clinic;
        $this->transferOn = $journey->transfer_on?->toDateString();
        $this->dueOn = $journey->due_on?->toDateString();
    }

    public function moveTo(string $status): void
    {
        $this->journey->moveTo(JourneyStatus::from($status));
        $this->dispatch('toast', message: 'Status changed to '.$this->journey->status->label());
    }

    public function saveDetails(): void
    {
        $validated = $this->validate([
            'clinic' => ['nullable', 'string', 'max:255'],
            'transferOn' => ['nullable', 'date'],
            'dueOn' => ['nullable', 'date', 'after_or_equal:transferOn'],
        ]);

        $this->journey->update([
            'clinic' => $validated['clinic'] ?: null,
            'transfer_on' => $validated['transferOn'] ?: null,
            'due_on' => $validated['dueOn'] ?: null,
        ]);

        $this->dispatch('toast', message: 'Details saved');
    }

    /**
     * Appointments involving either side of the match.
     *
     * @return Collection<int, Appointment>
     */
    #[Computed]
    public function appointments(): Collection
    {
        return Appointment::query()
            ->where(fn (Builder $query) => $query
                ->where('surrogate_id', $this->journey->surrogate_id)
                ->orWhere('intended_parent_id', $this->journey->intended_parent_id))
            ->upcoming()
            ->limit(6)
            ->get();
    }

    #[On('appointment-saved')]
    public function refreshAppointments(): void
    {
        unset($this->appointments);
    }

    public function render(): mixed
    {
        $this->journey->loadMissing(['surrogate', 'intendedParent']);

        return view('livewire.admin.journeys.show')
            ->title($this->journey->surrogate->first_name.' & '.$this->journey->intendedParent->displayName());
    }
}
