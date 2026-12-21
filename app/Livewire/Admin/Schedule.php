<?php

namespace App\Livewire\Admin;

use App\Models\Appointment;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

/**
 * Week agenda: seven columns on desktop, stacked days on phones.
 */
#[Title('Scheduling')]
class Schedule extends Component
{
    #[Url(as: 'week')]
    public string $weekStart = '';

    public function mount(): void
    {
        $this->weekStart = $this->normalizeWeek($this->weekStart ?: today()->toDateString());
    }

    public function previousWeek(): void
    {
        $this->weekStart = Carbon::parse($this->weekStart)->subWeek()->toDateString();
    }

    public function nextWeek(): void
    {
        $this->weekStart = Carbon::parse($this->weekStart)->addWeek()->toDateString();
    }

    public function thisWeek(): void
    {
        $this->weekStart = $this->normalizeWeek(today()->toDateString());
    }

    #[On('appointment-saved')]
    public function refreshWeek(): void
    {
        unset($this->week);
    }

    /**
     * Appointments for each day of the visible week, keyed by date.
     *
     * @return Collection<string, array{date: Carbon, appointments: Collection<int, Appointment>}>
     */
    #[Computed]
    public function week(): Collection
    {
        $start = Carbon::parse($this->weekStart);

        $appointments = Appointment::query()
            ->with(['surrogate', 'intendedParent'])
            ->whereBetween('starts_at', [$start, $start->copy()->addWeek()])
            ->orderBy('starts_at')
            ->get()
            ->groupBy(fn (Appointment $appointment): string => $appointment->starts_at->toDateString());

        return collect(range(0, 6))->mapWithKeys(function (int $offset) use ($start, $appointments): array {
            $date = $start->copy()->addDays($offset);

            return [$date->toDateString() => ['date' => $date, 'appointments' => $appointments->get($date->toDateString(), collect())]];
        });
    }

    private function normalizeWeek(string $date): string
    {
        return Carbon::parse($date)->startOfWeek(Carbon::SUNDAY)->toDateString();
    }
}
