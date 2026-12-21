<div>
    <x-page-header title="Surrogates" description="Applicants and gestational carriers in your pipeline.">
        <x-slot:actions>
            <x-button :href="route('admin.surrogates.create')" icon="plus">Add surrogate</x-button>
        </x-slot:actions>
    </x-page-header>

    @include('livewire.admin.partials.filters', ['stages' => \App\Enums\SurrogateStage::cases(), 'counts' => $this->stageCounts])

    <x-card :padded="false">
        {{-- Table from md: up --}}
        <div class="hidden md:block">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-line text-xs uppercase tracking-wide text-ink-faint">
                    <tr>
                        <th class="px-5 py-3 font-medium">Name</th>
                        <th class="px-5 py-3 font-medium">Stage</th>
                        <th class="px-5 py-3 font-medium">Location</th>
                        <th class="px-5 py-3 font-medium">Age</th>
                        <th class="px-5 py-3 font-medium">Portal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @foreach ($this->surrogates as $surrogate)
                        <tr wire:key="surrogate-{{ $surrogate->id }}" class="relative transition hover:bg-muted/60">
                            <td class="px-5 py-3">
                                <a href="{{ route('admin.surrogates.show', $surrogate) }}" wire:navigate class="flex items-center gap-3 after:absolute after:inset-0">
                                    <x-avatar :initials="$surrogate->initials()" />
                                    <span class="min-w-0">
                                        <span class="block font-medium text-ink">{{ $surrogate->displayName() }}</span>
                                        <span class="block truncate text-xs text-ink-faint">{{ $surrogate->email }}</span>
                                    </span>
                                </a>
                            </td>
                            <td class="px-5 py-3"><x-badge :tone="$surrogate->stage->tone()">{{ $surrogate->stage->label() }}</x-badge></td>
                            <td class="px-5 py-3 text-ink-soft">{{ $surrogate->location() ?: '—' }}</td>
                            <td class="px-5 py-3 tabular-nums text-ink-soft">{{ $surrogate->age() ?? '—' }}</td>
                            <td class="px-5 py-3">
                                @if ($surrogate->hasPortalAccess())
                                    <span class="inline-flex items-center gap-1.5 text-xs text-emerald-600 dark:text-emerald-400"><span class="size-1.5 rounded-full bg-current"></span>Active</span>
                                @else
                                    <span class="text-xs text-ink-faint">No access</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Cards on phones --}}
        <ul class="divide-y divide-line md:hidden">
            @foreach ($this->surrogates as $surrogate)
                <li wire:key="surrogate-card-{{ $surrogate->id }}">
                    <a href="{{ route('admin.surrogates.show', $surrogate) }}" wire:navigate class="flex items-center gap-3 px-4 py-3 active:bg-muted">
                        <x-avatar :initials="$surrogate->initials()" />
                        <span class="min-w-0 flex-1">
                            <span class="block font-medium text-ink">{{ $surrogate->displayName() }}</span>
                            <span class="block truncate text-xs text-ink-faint">{{ $surrogate->location() ?: $surrogate->email }}</span>
                        </span>
                        <x-badge :tone="$surrogate->stage->tone()">{{ $surrogate->stage->label() }}</x-badge>
                    </a>
                </li>
            @endforeach
        </ul>

        @if ($this->surrogates->isEmpty())
            <x-empty-state icon="search" title="No surrogates found" description="Try a different search or stage." />
        @endif
    </x-card>

    <div class="mt-4">{{ $this->surrogates->links() }}</div>
</div>
