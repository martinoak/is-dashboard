<div>
    <x-page-header title="Intended Parents" description="Individuals and couples building their family with you.">
        <x-slot:actions>
            <x-button :href="route('admin.parents.create')" icon="plus">Add parents</x-button>
        </x-slot:actions>
    </x-page-header>

    @include('livewire.admin.partials.filters', ['stages' => \App\Enums\ParentStage::cases(), 'counts' => $this->stageCounts])

    <x-card :padded="false">
        <div class="hidden md:block">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-line text-xs uppercase tracking-wide text-ink-faint">
                    <tr>
                        <th class="px-5 py-3 font-medium">Name</th>
                        <th class="px-5 py-3 font-medium">Stage</th>
                        <th class="px-5 py-3 font-medium">Location</th>
                        <th class="px-5 py-3 font-medium">Embryos</th>
                        <th class="px-5 py-3 font-medium">Portal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @foreach ($this->parents as $parent)
                        <tr wire:key="parent-{{ $parent->id }}" class="relative transition hover:bg-muted/60">
                            <td class="px-5 py-3">
                                <a href="{{ route('admin.parents.show', $parent) }}" wire:navigate class="flex items-center gap-3 after:absolute after:inset-0">
                                    <x-avatar :initials="$parent->initials()" />
                                    <span class="min-w-0">
                                        <span class="block font-medium text-ink">{{ $parent->displayName() }}</span>
                                        <span class="block truncate text-xs text-ink-faint">{{ $parent->email }}</span>
                                    </span>
                                </a>
                            </td>
                            <td class="px-5 py-3"><x-badge :tone="$parent->stage->tone()">{{ $parent->stage->label() }}</x-badge></td>
                            <td class="px-5 py-3 text-ink-soft">{{ $parent->location() ?: '—' }}</td>
                            <td class="px-5 py-3 text-ink-soft">{{ $parent->embryos_ready ? 'Ready' : 'Not yet' }}</td>
                            <td class="px-5 py-3">
                                @if ($parent->hasPortalAccess())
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

        <ul class="divide-y divide-line md:hidden">
            @foreach ($this->parents as $parent)
                <li wire:key="parent-card-{{ $parent->id }}">
                    <a href="{{ route('admin.parents.show', $parent) }}" wire:navigate class="flex items-center gap-3 px-4 py-3 active:bg-muted">
                        <x-avatar :initials="$parent->initials()" />
                        <span class="min-w-0 flex-1">
                            <span class="block font-medium text-ink">{{ $parent->displayName() }}</span>
                            <span class="block truncate text-xs text-ink-faint">{{ $parent->location() ?: $parent->email }}</span>
                        </span>
                        <x-badge :tone="$parent->stage->tone()">{{ $parent->stage->label() }}</x-badge>
                    </a>
                </li>
            @endforeach
        </ul>

        @if ($this->parents->isEmpty())
            <x-empty-state icon="search" title="No intended parents found" description="Try a different search or stage." />
        @endif
    </x-card>

    <div class="mt-4">{{ $this->parents->links() }}</div>
</div>
