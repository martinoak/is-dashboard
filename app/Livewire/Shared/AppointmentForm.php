<?php

namespace App\Livewire\Shared;

use App\Enums\AppointmentType;
use App\Models\Appointment;
use App\Models\IntendedParent;
use App\Models\Surrogate;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Component;

/**
 * Modal for booking or editing an appointment; opened via `book-appointment` / `edit-appointment` events.
 */
class AppointmentForm extends Component
{
    public bool $open = false;

    #[Locked]
    public ?int $appointmentId = null;

    public string $type = 'intake';

    public string $title = '';

    public string $date = '';

    public string $time = '10:00';

    public int $duration = 30;

    public ?int $surrogateId = null;

    public ?int $parentId = null;

    public string $location = 'Video call';

    public string $notes = '';

    #[On('book-appointment')]
    public function book(?string $date = null, ?int $surrogateId = null, ?int $parentId = null): void
    {
        $this->resetExcept();
        $this->resetErrorBag();
        $this->date = $date ?? today()->toDateString();
        $this->surrogateId = $surrogateId;
        $this->parentId = $parentId;
        $this->open = true;
    }

    #[On('edit-appointment')]
    public function edit(int $id): void
    {
        $appointment = Appointment::findOrFail($id);

        $this->resetErrorBag();
        $this->fill([
            'appointmentId' => $appointment->id,
            'type' => $appointment->type->value,
            'title' => $appointment->title,
            'date' => $appointment->starts_at->toDateString(),
            'time' => $appointment->starts_at->format('H:i'),
            'duration' => $appointment->duration_minutes,
            'surrogateId' => $appointment->surrogate_id,
            'parentId' => $appointment->intended_parent_id,
            'location' => (string) $appointment->location,
            'notes' => (string) $appointment->notes,
            'open' => true,
        ]);
    }

    public function save(): void
    {
        $validated = $this->validate([
            'type' => ['required', Rule::enum(AppointmentType::class)],
            'title' => ['nullable', 'string', 'max:255'],
            'date' => ['required', 'date'],
            'time' => ['required', 'date_format:H:i'],
            'duration' => ['required', 'integer', 'min:5', 'max:480'],
            'surrogateId' => ['nullable', 'exists:surrogates,id'],
            'parentId' => ['nullable', 'exists:intended_parents,id'],
            'location' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        Appointment::updateOrCreate(['id' => $this->appointmentId], [
            'type' => $validated['type'],
            'title' => $validated['title'] ?: AppointmentType::from($validated['type'])->label(),
            'starts_at' => Carbon::parse("{$validated['date']} {$validated['time']}"),
            'duration_minutes' => $validated['duration'],
            'surrogate_id' => $validated['surrogateId'],
            'intended_parent_id' => $validated['parentId'],
            'location' => $validated['location'],
            'notes' => $validated['notes'],
        ]);

        $this->open = false;
        $this->dispatch('appointment-saved');
        $this->dispatch('toast', message: $this->appointmentId ? 'Appointment updated' : 'Appointment booked');
    }

    public function delete(): void
    {
        Appointment::findOrFail($this->appointmentId)->delete();

        $this->open = false;
        $this->dispatch('appointment-saved');
        $this->dispatch('toast', message: 'Appointment cancelled');
    }

    /**
     * @return array<int, string>
     */
    #[Computed]
    public function surrogateOptions(): array
    {
        return Surrogate::query()->orderBy('first_name')->get()->mapWithKeys(fn (Surrogate $surrogate): array => [$surrogate->id => $surrogate->displayName()])->all();
    }

    /**
     * @return array<int, string>
     */
    #[Computed]
    public function parentOptions(): array
    {
        return IntendedParent::query()->orderBy('first_name')->get()->mapWithKeys(fn (IntendedParent $parent): array => [$parent->id => $parent->displayName()])->all();
    }
}
