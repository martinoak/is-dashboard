<div>
    <a href="{{ route('admin.parents.index') }}" wire:navigate class="mb-4 inline-flex items-center gap-1 text-sm text-ink-soft hover:text-ink">
        <x-icon name="arrow-left" class="size-4" /> Intended Parents
    </a>

    @include('livewire.admin.partials.profile-header', [
        'profile' => $parent,
        'stageOptions' => \App\Enums\ParentStage::options(),
        'editUrl' => route('admin.parents.edit', $parent),
        'subtitle' => $parent->location(),
    ])

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            @include('livewire.admin.partials.journey-card', ['journey' => $parent->activeJourney, 'partner' => $parent->activeJourney?->surrogate, 'canMatch' => $parent->stage === \App\Enums\ParentStage::Matching, 'matchQuery' => ['parent' => $parent->id]])

            <x-card title="Family">
                <dl class="grid grid-cols-2 gap-x-6 gap-y-4 text-sm">
                    <div><dt class="text-ink-faint">Parents</dt><dd class="mt-0.5 font-medium text-ink">{{ $parent->partner_name ? 'Couple' : 'Single parent' }}</dd></div>
                    <div><dt class="text-ink-faint">Embryos</dt><dd class="mt-0.5 font-medium text-ink">{{ $parent->embryos_ready ? 'Ready for transfer' : 'Not yet created' }}</dd></div>
                </dl>
                @if ($parent->bio)
                    <p class="mt-5 border-t border-line pt-4 text-sm leading-relaxed text-ink-soft">{{ $parent->bio }}</p>
                @endif
            </x-card>

            <livewire:shared.task-list taskable-type="intended_parent" :taskable-id="$parent->id" :key="'tasks-parent-'.$parent->id" />
            <livewire:shared.notes-feed notable-type="intended_parent" :notable-id="$parent->id" :key="'notes-parent-'.$parent->id" />
        </div>

        <div class="space-y-6">
            @include('livewire.admin.partials.contact-card', ['profile' => $parent])
            <livewire:admin.portal-access profile-type="intended_parent" :profile-id="$parent->id" :key="'portal-parent-'.$parent->id" />
            @include('livewire.admin.partials.appointments-card', ['appointments' => $this->appointments, 'bookParams' => ['parentId' => $parent->id]])
        </div>
    </div>

    <div class="mt-8 flex justify-end">
        <button type="button" wire:click="delete" wire:confirm="Delete {{ $parent->displayName() }} and all related matches, to-dos and appointments?" class="text-sm text-ink-faint hover:text-red-600">Delete intended parents</button>
    </div>

    <livewire:shared.appointment-form />
</div>
