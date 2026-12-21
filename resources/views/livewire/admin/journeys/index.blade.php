<div>
    <x-page-header title="Matches" description="Every surrogate–family pairing and where their journey stands.">
        <x-slot:actions>
            <x-button icon="link" wire:click="$set('showForm', true)">New match</x-button>
        </x-slot:actions>
    </x-page-header>

    <div class="mb-4 inline-flex rounded-xl border border-line bg-surface p-1 shadow-xs">
        @foreach (['active' => 'Active', 'all' => 'All matches'] as $value => $label)
            <button type="button" wire:click="$set('filter', '{{ $value }}')" @class([
                'rounded-lg px-3 py-1.5 text-sm font-medium transition',
                'bg-muted text-ink' => $filter === $value,
                'text-ink-soft hover:text-ink' => $filter !== $value,
            ])>{{ $label }}</button>
        @endforeach
    </div>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">
        @forelse ($this->journeys as $journey)
            <a href="{{ route('admin.journeys.show', $journey) }}" wire:navigate wire:key="journey-{{ $journey->id }}" class="group rounded-2xl border border-line bg-surface p-5 shadow-xs transition hover:border-brand-300 dark:hover:border-brand-500/30">
                <div class="flex items-center justify-between">
                    <div class="flex -space-x-2">
                        <x-avatar :initials="$journey->surrogate->initials()" class="ring-2 ring-surface" />
                        <x-avatar :initials="$journey->intendedParent->initials()" class="ring-2 ring-surface" />
                    </div>
                    <x-badge :tone="$journey->status->tone()">{{ $journey->status->label() }}</x-badge>
                </div>
                <p class="mt-4 font-semibold text-ink">{{ $journey->surrogate->displayName() }}</p>
                <p class="text-sm text-ink-soft">with {{ $journey->intendedParent->displayName() }}</p>

                <div class="mt-4 h-1.5 overflow-hidden rounded-full bg-muted">
                    <div class="h-full rounded-full bg-brand-500 transition-all" style="width: {{ $journey->progress() }}%"></div>
                </div>
                <div class="mt-3 flex justify-between text-xs text-ink-faint">
                    <span>Matched {{ $journey->matched_on->format('M j, Y') }}</span>
                    @if ($journey->due_on)
                        <span>Due {{ $journey->due_on->format('M Y') }}</span>
                    @elseif ($journey->clinic)
                        <span>{{ $journey->clinic }}</span>
                    @endif
                </div>
            </a>
        @empty
            <div class="col-span-full rounded-2xl border border-dashed border-line">
                <x-empty-state icon="link" title="No matches yet" description="Pair an approved surrogate with intended parents to start a journey." />
            </div>
        @endforelse
    </div>

    <x-modal wire:model="showForm" title="New match">
        <form wire:submit="create" class="space-y-4">
            <x-form.select label="Surrogate" wire:model="surrogateId" :options="$this->availableSurrogates" placeholder="Select an approved surrogate" />
            <x-form.select label="Intended parents" wire:model="parentId" :options="$this->availableParents" placeholder="Select parents in matching" />
            <x-form.input label="Clinic" wire:model="clinic" placeholder="e.g. Pacific Fertility" />
            <p class="rounded-xl bg-muted px-3 py-2 text-xs text-ink-soft">Both profiles move to <strong>Matched</strong>, and the match appears on their portal dashboards.</p>
            <div class="flex justify-end">
                <x-button type="submit">Create match</x-button>
            </div>
        </form>
    </x-modal>
</div>
