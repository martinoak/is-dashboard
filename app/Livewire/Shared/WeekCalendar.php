<?php

namespace App\Livewire\Shared;

use App\Models\Appointment;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

/**
 * Compact week strip with the selected day's agenda (dashboard widget).
 */
class WeekCalendar extends Component
{
    public string $weekStart;

    public string $selectedDate;

    public function mount(): void
    {
        $this->goToToday();
    }

    public function goToToday(): void
    {
        $this->weekStart = today()->startOfWeek(Carbon::SUNDAY)->toDateString();
        $this->selectedDate = today()->toDateString();
    }

    public function previousWeek(): void
    {
        $this->shiftWeek(-1);
    }

    public function nextWeek(): void
    {
        $this->shiftWeek(1);
    }

    public function select(string $date): void
    {
        $this->selectedDate = Carbon::parse($date)->toDateString();
    }

    #[On('appointment-saved')]
    public function refreshAgenda(): void
    {
        unset($this->appointmentCounts, $this->agenda);
    }

    /**
     * @return list<Carbon>
     */
    #[Computed]
    public function days(): array
    {
        $start = Carbon::parse($this->weekStart);

        return array_map(fn (int $offset): Carbon => $start->copy()->addDays($offset), range(0, 6));
    }

    /**
     * @return array<string, int>
     */
    #[Computed]
    public function appointmentCounts(): array
    {
        $start = Carbon::parse($this->weekStart);

        return Appointment::query()
            ->whereBetween('starts_at', [$start, $start->copy()->addDays(7)])
            ->pluck('starts_at')
            ->countBy(fn (Carbon $startsAt): string => $startsAt->toDateString())
            ->all();
    }

    /**
     * @return Collection<int, Appointment>
     */
    #[Computed]
    public function agenda(): Collection
    {
        return Appointment::query()
            ->with(['surrogate', 'intendedParent'])
            ->whereDate('starts_at', $this->selectedDate)
            ->orderBy('starts_at')
            ->get();
    }

    private function shiftWeek(int $weeks): void
    {
        $start = Carbon::parse($this->weekStart)->addWeeks($weeks);
        $this->weekStart = $start->toDateString();
        $this->selectedDate = today()->between($start, $start->copy()->endOfWeek(Carbon::SATURDAY))
            ? today()->toDateString()
            : $start->toDateString();
    }
}
