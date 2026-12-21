@php($start = $this->days[0])
@php($end = $this->days[6])

<x-card title="Calendar" :padded="false">
    <x-slot:actions>
        <button type="button" wire:click="previousWeek" class="rounded-lg p-1.5 text-ink-soft hover:bg-muted" aria-label="Previous week"><x-icon name="chevron-left" class="size-4" /></button>
        <button type="button" wire:click="goToToday" class="rounded-lg px-2 py-1 text-xs font-medium text-ink-soft hover:bg-muted">
            {{ $start->format('M j') }} – {{ $start->month === $end->month ? $end->format('j') : $end->format('M j') }}
        </button>
        <button type="button" wire:click="nextWeek" class="rounded-lg p-1.5 text-ink-soft hover:bg-muted" aria-label="Next week"><x-icon name="chevron-right" class="size-4" /></button>
    </x-slot:actions>

    <div class="grid grid-cols-7 gap-1 px-3 pt-3 sm:px-4">
        @foreach ($this->days as $day)
            @php($date = $day->toDateString())
            @php($count = $this->appointmentCounts[$date] ?? 0)
            <button type="button" wire:click="select('{{ $date }}')" wire:key="day-{{ $date }}" @class([
                'flex flex-col items-center gap-1 rounded-xl py-2 transition',
                'bg-brand-600 text-white shadow-sm shadow-brand-600/30' => $selectedDate === $date,
                'hover:bg-muted' => $selectedDate !== $date,
            ])>
                <span @class(['text-[11px] font-medium uppercase', 'text-white/80' => $selectedDate === $date, 'text-ink-faint' => $selectedDate !== $date])>{{ $day->format('D')[0] }}</span>
                <span @class(['text-sm font-semibold tabular-nums', 'text-brand-600 dark:text-brand-400' => $day->isToday() && $selectedDate !== $date])>{{ $day->day }}</span>
                <span @class([
                    'size-1.5 rounded-full',
                    'invisible' => $count === 0,
                    'bg-white' => $selectedDate === $date,
                    'bg-brand-500' => $selectedDate !== $date,
                ])></span>
            </button>
        @endforeach
    </div>

    <ul class="space-y-2 p-3 sm:p-4">
        @forelse ($this->agenda as $appointment)
            <li wire:key="agenda-{{ $appointment->id }}">
                <button type="button" wire:click="$dispatch('edit-appointment', { id: {{ $appointment->id }} })" class="flex w-full items-center gap-3 rounded-xl border border-line px-3 py-2.5 text-left transition hover:border-brand-300 dark:hover:border-brand-500/30">
                    <span class="w-16 shrink-0 text-xs font-semibold tabular-nums text-ink-soft">{{ $appointment->starts_at->format('g:i A') }}</span>
                    <span class="min-w-0 flex-1">
                        <span class="block truncate text-sm font-medium text-ink">{{ $appointment->attendees() ?: 'Team' }}</span>
                        <span class="block truncate text-xs text-ink-faint">{{ $appointment->title }} · {{ $appointment->duration_minutes }} min</span>
                    </span>
                </button>
            </li>
        @empty
            <li class="py-6 text-center text-sm text-ink-faint">Nothing scheduled</li>
        @endforelse

        <li>
            <button type="button" wire:click="$dispatch('book-appointment', { date: '{{ $selectedDate }}' })" class="flex w-full items-center justify-center gap-1.5 rounded-xl border border-dashed border-line py-2.5 text-sm font-medium text-ink-soft transition hover:border-brand-400 hover:text-brand-600 dark:hover:border-brand-500/40 dark:hover:text-brand-300">
                <x-icon name="plus" class="size-4" /> Book {{ \Illuminate\Support\Carbon::parse($selectedDate)->format('M j') }}
            </button>
        </li>
    </ul>
</x-card>
