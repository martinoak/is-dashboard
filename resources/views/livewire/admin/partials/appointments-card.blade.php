{{-- Expects $appointments and $bookParams (pre-filled attendee for the booking modal). --}}
<x-card title="Upcoming" :padded="false">
    <x-slot:actions>
        <x-button size="sm" variant="secondary" icon="plus" x-on:click="$dispatch('book-appointment', {{ Js::from($bookParams) }})">Book</x-button>
    </x-slot:actions>
    <ul class="divide-y divide-line">
        @forelse ($appointments as $appointment)
            <li wire:key="upcoming-{{ $appointment->id }}">
                <button type="button" x-on:click="$dispatch('edit-appointment', { id: {{ $appointment->id }} })" class="flex w-full items-center gap-3 px-4 py-3 text-left hover:bg-muted/60 sm:px-5">
                    <span class="flex w-11 shrink-0 flex-col items-center rounded-lg bg-muted py-1">
                        <span class="text-[10px] font-semibold uppercase text-brand-600 dark:text-brand-400">{{ $appointment->starts_at->format('M') }}</span>
                        <span class="text-base font-semibold leading-none text-ink">{{ $appointment->starts_at->day }}</span>
                    </span>
                    <span class="min-w-0">
                        <span class="block truncate text-sm font-medium text-ink">{{ $appointment->title }}</span>
                        <span class="block text-xs text-ink-faint">{{ $appointment->starts_at->format('D g:i A') }} · {{ $appointment->location }}</span>
                    </span>
                </button>
            </li>
        @empty
            <li class="px-5 py-6 text-center text-sm text-ink-faint">Nothing scheduled</li>
        @endforelse
    </ul>
</x-card>
