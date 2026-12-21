@php($steps = \App\Enums\JourneyStatus::steps())
@php($index = array_search($journey->status, $steps, true))

<div>
    <a href="{{ route('admin.journeys.index') }}" wire:navigate class="mb-4 inline-flex items-center gap-1 text-sm text-ink-soft hover:text-ink">
        <x-icon name="arrow-left" class="size-4" /> Matches
    </a>

    <div class="mb-6 rounded-2xl border border-line bg-surface p-4 shadow-xs sm:p-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-4">
                <div class="flex -space-x-3">
                    <x-avatar :initials="$journey->surrogate->initials()" size="lg" class="ring-4 ring-surface" />
                    <x-avatar :initials="$journey->intendedParent->initials()" size="lg" class="ring-4 ring-surface" />
                </div>
                <div>
                    <h1 class="text-xl font-semibold tracking-tight text-ink sm:text-2xl">
                        <a href="{{ $journey->surrogate->adminUrl() }}" wire:navigate class="hover:text-brand-600 dark:hover:text-brand-300">{{ $journey->surrogate->displayName() }}</a>
                        <span class="text-ink-faint">&</span>
                        <a href="{{ $journey->intendedParent->adminUrl() }}" wire:navigate class="hover:text-brand-600 dark:hover:text-brand-300">{{ $journey->intendedParent->displayName() }}</a>
                    </h1>
                    <p class="text-sm text-ink-soft">Matched {{ $journey->matched_on->format('F j, Y') }} · {{ $journey->matched_on->diffForHumans() }}</p>
                </div>
            </div>
            <x-badge :tone="$journey->status->tone()" class="self-start text-sm sm:self-center">{{ $journey->status->label() }}</x-badge>
        </div>

        <div class="mt-6 border-t border-line pt-6">
            <x-progress-steps :steps="$steps" :current="$journey->status" />
        </div>

        @if ($journey->status->isActive())
            <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:items-center sm:justify-between">
                <button type="button" wire:click="moveTo('cancelled')" wire:confirm="Cancel this match? Both profiles return to matching." class="text-sm text-ink-faint hover:text-red-600">Cancel match</button>
                <div class="flex gap-2">
                    @if ($index > 0)
                        <x-button variant="secondary" wire:click="moveTo('{{ $steps[$index - 1]->value }}')">Back</x-button>
                    @endif
                    <x-button wire:click="moveTo('{{ $steps[$index + 1]->value }}')" class="flex-1 sm:flex-none">
                        Move to {{ $steps[$index + 1]->label() }} <x-icon name="chevron-right" class="size-4" />
                    </x-button>
                </div>
            </div>
        @elseif ($journey->status === \App\Enums\JourneyStatus::Cancelled)
            <p class="mt-6 rounded-xl bg-muted px-4 py-3 text-sm text-ink-soft">This match was cancelled.</p>
        @endif
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <x-card title="Medical details">
                <form wire:submit="saveDetails" class="grid gap-4 sm:grid-cols-3">
                    <x-form.input label="Clinic" wire:model="clinic" />
                    <x-form.input label="Transfer date" type="date" wire:model="transferOn" />
                    <x-form.input label="Due date" type="date" wire:model="dueOn" />
                    <div class="flex justify-end sm:col-span-3">
                        <x-button type="submit" variant="secondary">Save details</x-button>
                    </div>
                </form>
            </x-card>

            <livewire:shared.notes-feed notable-type="journey" :notable-id="$journey->id" :key="'notes-journey-'.$journey->id" />
        </div>

        <div class="space-y-6">
            @include('livewire.admin.partials.appointments-card', ['appointments' => $this->appointments, 'bookParams' => ['surrogateId' => $journey->surrogate_id, 'parentId' => $journey->intended_parent_id]])
        </div>
    </div>

    <livewire:shared.appointment-form />
</div>
