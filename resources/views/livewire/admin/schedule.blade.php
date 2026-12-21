@php($start = \Illuminate\Support\Carbon::parse($weekStart))

<div>
    <x-page-header title="Scheduling" :description="$start->format('F j').' – '.$start->copy()->addDays(6)->format('F j, Y')">
        <x-slot:actions>
            <div class="flex items-center rounded-xl border border-line bg-surface shadow-xs">
                <button type="button" wire:click="previousWeek" class="p-2.5 text-ink-soft hover:text-ink" aria-label="Previous week"><x-icon name="chevron-left" class="size-4" /></button>
                <button type="button" wire:click="thisWeek" class="border-x border-line px-3 py-2 text-sm font-medium text-ink">Today</button>
                <button type="button" wire:click="nextWeek" class="p-2.5 text-ink-soft hover:text-ink" aria-label="Next week"><x-icon name="chevron-right" class="size-4" /></button>
            </div>
            <x-button icon="plus" wire:click="$dispatch('book-appointment')">Book</x-button>
        </x-slot:actions>
    </x-page-header>

    <div class="grid grid-cols-1 gap-3 lg:grid-cols-7" wire:loading.class="opacity-60">
        @foreach ($this->week as $date => $day)
            <section wire:key="day-{{ $date }}" @class([
                'flex flex-col rounded-2xl border bg-surface shadow-xs lg:min-h-[28rem]',
                'border-brand-300 dark:border-brand-500/40' => $day['date']->isToday(),
                'border-line' => ! $day['date']->isToday(),
            ])>
                <header class="flex items-center justify-between border-b border-line px-3 py-2.5 lg:flex-col lg:items-start lg:gap-0.5">
                    <span class="text-xs font-semibold uppercase tracking-wide text-ink-faint">{{ $day['date']->format('D') }}</span>
                    <span @class([
                        'text-sm font-semibold lg:text-xl',
                        'text-brand-600 dark:text-brand-400' => $day['date']->isToday(),
                        'text-ink' => ! $day['date']->isToday(),
                    ])>{{ $day['date']->format('M j') }}</span>
                </header>

                <ul class="flex-1 space-y-2 p-2">
                    @foreach ($day['appointments'] as $appointment)
                        <li wire:key="appointment-{{ $appointment->id }}">
                            <button type="button" wire:click="$dispatch('edit-appointment', { id: {{ $appointment->id }} })" class="w-full rounded-xl border border-line bg-muted/60 p-2.5 text-left transition hover:border-brand-300 dark:hover:border-brand-500/30">
                                <span class="block text-xs font-semibold tabular-nums text-brand-600 dark:text-brand-400">{{ $appointment->starts_at->format('g:i A') }}</span>
                                <span class="mt-0.5 block text-sm font-medium leading-snug text-ink">{{ $appointment->title }}</span>
                                @if ($appointment->attendees())
                                    <span class="mt-0.5 block text-xs leading-snug text-ink-soft">{{ $appointment->attendees() }}</span>
                                @endif
                            </button>
                        </li>
                    @endforeach
                </ul>

                <button type="button" wire:click="$dispatch('book-appointment', { date: '{{ $date }}' })" class="m-2 mt-0 flex items-center justify-center gap-1 rounded-lg py-1.5 text-xs font-medium text-ink-faint transition hover:bg-muted hover:text-ink">
                    <x-icon name="plus" class="size-3.5" /> Add
                </button>
            </section>
        @endforeach
    </div>

    <livewire:shared.appointment-form />
</div>
