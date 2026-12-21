{{-- Expects $journey (active Journey|null), $partner (the other side), $canMatch, $matchQuery. --}}
<x-card title="Journey">
    @if ($journey)
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <x-avatar :initials="$partner->initials()" />
                <div>
                    <p class="text-xs text-ink-faint">Matched with</p>
                    <a href="{{ $partner->adminUrl() }}" wire:navigate class="font-medium text-ink hover:text-brand-600 dark:hover:text-brand-300">{{ $partner->displayName() }}</a>
                </div>
            </div>
            <x-button variant="secondary" size="sm" :href="route('admin.journeys.show', $journey)">Open match →</x-button>
        </div>
        <div class="mt-5">
            <x-progress-steps :steps="\App\Enums\JourneyStatus::steps()" :current="$journey->status" />
        </div>
    @elseif ($canMatch)
        <x-empty-state icon="link" title="Ready to match" description="This profile is approved and waiting for the right family.">
            <x-button class="mt-4" icon="link" :href="route('admin.journeys.index', [...$matchQuery, 'create' => 1])">Create match</x-button>
        </x-empty-state>
    @else
        <p class="text-sm text-ink-soft">No active match. Move the profile through screening to make it available for matching.</p>
    @endif
</x-card>
