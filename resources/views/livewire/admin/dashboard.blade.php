<div>
    <x-page-header :title="$this->greeting().', '.str(auth()->user()->name)->before(' ')" :description="'Here’s your pipeline for '.now()->format('l, F j')">
        <x-slot:actions>
            <x-button variant="secondary" icon="calendar" wire:click="$dispatch('book-appointment')">Book</x-button>
            <x-button :href="route('admin.surrogates.create')" icon="plus">Add surrogate</x-button>
        </x-slot:actions>
    </x-page-header>

    @if ($this->stats['applications'] > 0)
        <a href="{{ route('admin.surrogates.index', ['stage' => 'applied']) }}" wire:navigate class="mb-6 flex items-center gap-3 rounded-2xl border border-brand-200 bg-brand-50 px-4 py-3 text-sm text-brand-800 transition hover:bg-brand-100 dark:border-brand-500/20 dark:bg-brand-500/10 dark:hover:bg-brand-500/15 dark:text-brand-200">
            <x-icon name="sparkles" class="text-brand-500" />
            <span class="flex-1"><strong>{{ $this->stats['applications'] }} new {{ str('application')->plural($this->stats['applications']) }}</strong> waiting for review</span>
            <span class="font-medium">Review →</span>
        </a>
    @endif

    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat label="Surrogates" :value="$this->stats['surrogates']" icon="heart" :href="route('admin.surrogates.index')" />
        <x-stat label="Intended parents" :value="$this->stats['parents']" icon="users" :href="route('admin.parents.index')" />
        <x-stat label="Active matches" :value="$this->stats['matches']" icon="link" :href="route('admin.journeys.index')" />
        <x-stat label="Open to-dos" :value="$this->stats['tasks']" icon="check-circle" :href="route('admin.tasks')" />
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <livewire:shared.task-list :limit="8" />
            <livewire:shared.notes-feed />
        </div>

        <div class="space-y-6">
            <livewire:shared.week-calendar />

            <x-card title="Surrogate pipeline">
                @php($max = max(1, max(array_column($this->pipeline, 'count'))))
                <ul class="space-y-3">
                    @foreach ($this->pipeline as $value => $row)
                        <li>
                            <a href="{{ route('admin.surrogates.index', ['stage' => $value]) }}" wire:navigate class="group block">
                                <div class="mb-1 flex justify-between text-sm">
                                    <span class="text-ink-soft group-hover:text-ink">{{ $row['stage']->label() }}</span>
                                    <span class="font-medium tabular-nums text-ink">{{ $row['count'] }}</span>
                                </div>
                                <div class="h-1.5 overflow-hidden rounded-full bg-muted">
                                    <div class="h-full rounded-full bg-brand-500" style="width: {{ $row['count'] / $max * 100 }}%"></div>
                                </div>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </x-card>

            <x-card title="Active matches" :padded="false">
                <x-slot:actions>
                    <a href="{{ route('admin.journeys.index') }}" wire:navigate class="text-xs font-medium text-brand-600 dark:text-brand-400">View all</a>
                </x-slot:actions>
                <ul class="divide-y divide-line">
                    @forelse ($this->activeJourneys as $journey)
                        <li>
                            <a href="{{ route('admin.journeys.show', $journey) }}" wire:navigate class="block px-4 py-3 hover:bg-muted/60 sm:px-5">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="truncate text-sm font-medium text-ink">{{ $journey->surrogate->displayName() }} <span class="text-ink-faint">&</span> {{ $journey->intendedParent->displayName() }}</p>
                                    <x-badge :tone="$journey->status->tone()">{{ $journey->status->label() }}</x-badge>
                                </div>
                                <div class="mt-2 h-1 overflow-hidden rounded-full bg-muted">
                                    <div class="h-full rounded-full bg-brand-500" style="width: {{ $journey->progress() }}%"></div>
                                </div>
                            </a>
                        </li>
                    @empty
                        <li><x-empty-state icon="link" title="No active matches" /></li>
                    @endforelse
                </ul>
            </x-card>
        </div>
    </div>

    <livewire:shared.appointment-form />
</div>
