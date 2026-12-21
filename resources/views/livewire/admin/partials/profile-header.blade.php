{{-- Expects $profile, $stageOptions, $editUrl, $subtitle. The component exposes a live `stage` property. --}}
<div class="mb-6 flex flex-col gap-4 rounded-2xl border border-line bg-surface p-4 shadow-xs sm:flex-row sm:items-center sm:p-5">
    <x-avatar :initials="$profile->initials()" size="lg" />
    <div class="min-w-0 flex-1">
        <h1 class="text-xl font-semibold tracking-tight text-ink sm:text-2xl">{{ $profile->displayName() }}</h1>
        <p class="mt-0.5 text-sm text-ink-soft">{{ $profile->typeLabel() }}@if ($subtitle) · {{ $subtitle }}@endif</p>
    </div>
    <div class="flex flex-wrap items-center gap-2">
        <label class="relative">
            <span class="sr-only">Stage</span>
            <select wire:model.live="stage" class="h-10 appearance-none rounded-xl border border-line bg-surface pl-3 pr-9 text-sm font-medium text-ink shadow-xs focus:border-brand-500 focus:outline-none">
                @foreach ($stageOptions as $value => $label)
                    <option value="{{ $value }}">{{ $label }}</option>
                @endforeach
            </select>
            <x-icon name="chevron-down" class="pointer-events-none absolute right-3 top-1/2 size-4 -translate-y-1/2 text-ink-faint" />
        </label>
        <x-button variant="secondary" icon="pencil" :href="$editUrl">Edit</x-button>
    </div>
</div>
