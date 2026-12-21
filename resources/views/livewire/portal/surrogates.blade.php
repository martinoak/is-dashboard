<div>
    <x-page-header title="Meet our surrogates" description="Approved profiles currently looking for their family. Tell us who you’d like to meet — we’ll set up a match call." />

    @unless ($this->canExpressInterest)
        <div class="mb-6 rounded-2xl border border-line bg-muted px-4 py-3 text-sm text-ink-soft">
            You can express interest once your coordinator moves you to the <strong class="text-ink">Matching</strong> stage.
        </div>
    @endunless

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @forelse ($this->surrogates as $surrogate)
            @php($isInterested = in_array($surrogate->id, $this->interestedIds, true))
            <article wire:key="surrogate-{{ $surrogate->id }}" class="flex flex-col rounded-2xl border border-line bg-surface p-5 shadow-xs">
                <div class="flex items-center gap-3">
                    <x-avatar :initials="$surrogate->initials()" size="lg" />
                    <div>
                        <h2 class="text-lg font-semibold text-ink">{{ $surrogate->publicName() }}</h2>
                        <p class="text-sm text-ink-soft">{{ collect([$surrogate->age() ? $surrogate->age().' yrs' : null, $surrogate->state])->filter()->implode(' · ') }}</p>
                    </div>
                </div>
                <div class="mt-4 flex flex-wrap gap-1.5">
                    <x-badge tone="brand">{{ $surrogate->previous_births }} previous {{ str('birth')->plural($surrogate->previous_births) }}</x-badge>
                    @if ($surrogate->bmi)
                        <x-badge>BMI {{ $surrogate->bmi }}</x-badge>
                    @endif
                </div>
                <p class="mt-4 flex-1 text-sm leading-relaxed text-ink-soft">{{ $surrogate->bio }}</p>

                @if ($isInterested)
                    <div class="mt-5 flex h-10 items-center justify-center gap-2 rounded-xl bg-emerald-50 text-sm font-medium text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-300">
                        <x-icon name="check" class="size-4" /> Interest sent
                    </div>
                @elseif ($this->canExpressInterest)
                    <x-button class="mt-5 w-full" icon="heart" wire:click="expressInterest({{ $surrogate->id }})" wire:loading.attr="disabled">I’d like to meet {{ $surrogate->first_name }}</x-button>
                @endif
            </article>
        @empty
            <div class="col-span-full rounded-2xl border border-dashed border-line">
                <x-empty-state icon="heart" title="No profiles available right now" description="New surrogates are approved every week — check back soon." />
            </div>
        @endforelse
    </div>
</div>
