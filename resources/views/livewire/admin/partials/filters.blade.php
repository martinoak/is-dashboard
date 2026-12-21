{{-- Search box + stage pills shared by the surrogate and parent lists. Expects $stages and $counts. --}}
<div class="mb-4 flex flex-col gap-3">
    <div class="relative max-w-sm">
        <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-ink-faint" />
        <input type="search" wire:model.live.debounce.300ms="search" placeholder="Search name, email or city…" aria-label="Search"
               class="h-10 w-full rounded-xl border border-line bg-surface pl-9 pr-3 text-sm text-ink shadow-xs placeholder:text-ink-faint focus:border-brand-500 focus:ring-3 focus:ring-brand-500/15 focus:outline-none">
    </div>

    <div class="-mx-4 flex gap-1.5 overflow-x-auto px-4 pb-1 sm:mx-0 sm:flex-wrap sm:px-0">
        <button type="button" wire:click="$set('stage', '')" @class([
            'whitespace-nowrap rounded-full border px-3 py-1 text-sm font-medium transition',
            'border-ink bg-ink text-canvas' => $stage === '',
            'border-line bg-surface text-ink-soft hover:text-ink' => $stage !== '',
        ])>All <span class="tabular-nums opacity-60">{{ array_sum($counts) }}</span></button>
        @foreach ($stages as $stageCase)
            <button type="button" wire:click="$set('stage', '{{ $stageCase->value }}')" @class([
                'whitespace-nowrap rounded-full border px-3 py-1 text-sm font-medium transition',
                'border-ink bg-ink text-canvas' => $stage === $stageCase->value,
                'border-line bg-surface text-ink-soft hover:text-ink' => $stage !== $stageCase->value,
            ])>{{ $stageCase->label() }} <span class="tabular-nums opacity-60">{{ $counts[$stageCase->value] ?? 0 }}</span></button>
        @endforeach
    </div>
</div>
