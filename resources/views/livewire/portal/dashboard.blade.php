@php
    $profile = $this->profile;
    $isSurrogate = $profile instanceof \App\Models\Surrogate;
    $journey = $profile->activeJourney;
    $partner = $journey ? ($isSurrogate ? $journey->intendedParent : $journey->surrogate) : null;
    $steps = $isSurrogate ? \App\Enums\SurrogateStage::journeySteps() : \App\Enums\ParentStage::journeySteps();
@endphp

<div>
    {{-- Hero --}}
    <section class="relative mb-6 overflow-hidden rounded-3xl bg-gradient-to-br from-brand-500 via-brand-600 to-brand-800 p-6 text-white shadow-lg shadow-brand-700/20 sm:p-8">
        <div class="pointer-events-none absolute -right-16 -top-16 size-64 rounded-full bg-white/10 blur-2xl" aria-hidden="true"></div>
        <p class="text-sm font-medium text-white/75">{{ now()->format('l, F j') }}</p>
        <h1 class="mt-1 text-2xl font-semibold tracking-tight sm:text-3xl">Hi {{ $profile->first_name }} 👋</h1>
        <p class="mt-2 max-w-xl text-white/85">{{ $profile->stage->description() }}</p>
        <div class="mt-5 inline-flex items-center gap-2 rounded-full bg-white/15 px-3 py-1 text-sm font-medium backdrop-blur">
            <span class="size-2 rounded-full bg-white"></span> {{ $profile->stage->label() }}
        </div>
    </section>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            @if ($isSurrogate && ! $profile->questionnaire_submitted_at)
                <x-card>
                    <div class="flex flex-col items-start gap-4 sm:flex-row sm:items-center">
                        <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-brand-50 text-brand-600 dark:bg-brand-500/10 dark:text-brand-300"><x-icon name="document" class="size-6" /></span>
                        <div class="flex-1">
                            <p class="font-semibold text-ink">Fill in your questionnaire</p>
                            <p class="text-sm text-ink-soft">It’s the first step, and our team needs it to review your application.</p>
                        </div>
                        <x-button :href="route('portal.questionnaire')">Start</x-button>
                    </div>
                </x-card>
            @endif

            <x-card title="Your journey">
                @if ($profile->stage->value === 'inactive')
                    <p class="text-sm text-ink-soft">Your profile is currently inactive. Message the team if you’d like to pick things back up.</p>
                @else
                    <x-progress-steps :steps="$steps" :current="$profile->stage" />
                @endif
            </x-card>

            @if ($journey)
                <x-card :title="$isSurrogate ? 'Your intended parents' : 'Your surrogate'">
                    <div class="flex items-start gap-4">
                        <x-avatar :initials="$partner->initials()" size="lg" />
                        <div class="min-w-0">
                            <p class="text-lg font-semibold text-ink">{{ $partner->displayName() }}</p>
                            <p class="text-sm text-ink-soft">{{ $partner->location() }}</p>
                            @if ($partner->bio)
                                <p class="mt-3 text-sm leading-relaxed text-ink-soft">{{ \Illuminate\Support\Str::limit($partner->bio, 260) }}</p>
                            @endif
                        </div>
                    </div>
                    <dl class="mt-5 grid grid-cols-2 gap-4 border-t border-line pt-4 text-sm sm:grid-cols-4">
                        <div><dt class="text-ink-faint">Status</dt><dd class="mt-1"><x-badge :tone="$journey->status->tone()">{{ $journey->status->label() }}</x-badge></dd></div>
                        <div><dt class="text-ink-faint">Clinic</dt><dd class="mt-1 font-medium text-ink">{{ $journey->clinic ?? '—' }}</dd></div>
                        <div><dt class="text-ink-faint">Transfer</dt><dd class="mt-1 font-medium text-ink">{{ $journey->transfer_on?->format('M j, Y') ?? 'TBD' }}</dd></div>
                        <div><dt class="text-ink-faint">Due date</dt><dd class="mt-1 font-medium text-ink">{{ $journey->due_on?->format('M j, Y') ?? 'TBD' }}</dd></div>
                    </dl>
                </x-card>
            @elseif (! $isSurrogate && $profile->stage === \App\Enums\ParentStage::Matching)
                <x-card>
                    <div class="flex flex-col items-start gap-4 sm:flex-row sm:items-center">
                        <span class="grid size-12 place-items-center rounded-2xl bg-brand-50 text-brand-600 dark:bg-brand-500/10 dark:text-brand-300"><x-icon name="heart" class="size-6" /></span>
                        <div class="flex-1">
                            <p class="font-semibold text-ink">Meet available surrogates</p>
                            <p class="text-sm text-ink-soft">Browse approved profiles and let us know who you’d like to meet.</p>
                        </div>
                        <x-button :href="route('portal.surrogates')">Browse profiles</x-button>
                    </div>
                </x-card>
            @endif

            <x-card title="Upcoming appointments" :padded="false">
                <ul class="divide-y divide-line">
                    @forelse ($this->appointments as $appointment)
                        <li class="flex items-center gap-4 px-4 py-3 sm:px-5">
                            <span class="flex w-12 shrink-0 flex-col items-center rounded-xl bg-muted py-1.5">
                                <span class="text-[10px] font-semibold uppercase text-brand-600 dark:text-brand-400">{{ $appointment->starts_at->format('M') }}</span>
                                <span class="text-lg font-semibold leading-none text-ink">{{ $appointment->starts_at->day }}</span>
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-medium text-ink">{{ $appointment->title }}</p>
                                <p class="text-xs text-ink-faint">{{ $appointment->starts_at->format('l · g:i A') }} · {{ $appointment->duration_minutes }} min</p>
                            </div>
                            @if ($appointment->location)
                                <span class="hidden items-center gap-1 text-xs text-ink-soft sm:flex"><x-icon name="map-pin" class="size-4" />{{ $appointment->location }}</span>
                            @endif
                        </li>
                    @empty
                        <li><x-empty-state icon="calendar" title="Nothing scheduled" description="Your coordinator will book your next appointment." /></li>
                    @endforelse
                </ul>
            </x-card>
        </div>

        <div class="space-y-6">
            <x-card title="Messages">
                @if ($this->latestMessage)
                    <div class="flex gap-3">
                        <x-avatar :initials="$this->latestMessage->sender->initials()" size="sm" />
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-ink">{{ $this->latestMessage->isFromClient() ? 'You' : $this->latestMessage->sender->name }}</p>
                            <p class="mt-0.5 line-clamp-3 text-sm text-ink-soft">{{ $this->latestMessage->body }}</p>
                            <p class="mt-1 text-xs text-ink-faint">{{ $this->latestMessage->created_at->diffForHumans() }}</p>
                        </div>
                    </div>
                @else
                    <p class="text-sm text-ink-soft">Questions? Your coordinator is one message away.</p>
                @endif
                <x-button variant="secondary" icon="chat" class="mt-4 w-full" :href="route('portal.messages')">
                    {{ $this->unreadCount ? $this->unreadCount.' new '.str('message')->plural($this->unreadCount) : 'Open messages' }}
                </x-button>
            </x-card>

            <x-card title="Your details">
                <ul class="space-y-3 text-sm">
                    <li class="flex items-center gap-3"><x-icon name="mail" class="size-4 text-ink-faint" /><span class="truncate text-ink">{{ $profile->email }}</span></li>
                    <li class="flex items-center gap-3"><x-icon name="phone" class="size-4 text-ink-faint" /><span class="text-ink">{{ $profile->phone ?: '—' }}</span></li>
                    <li class="flex items-center gap-3"><x-icon name="map-pin" class="size-4 text-ink-faint" /><span class="text-ink">{{ $profile->location() ?: '—' }}</span></li>
                </ul>
                <x-button variant="ghost" size="sm" class="mt-3 -ml-2.5" :href="route('portal.profile')">Update profile →</x-button>
            </x-card>
        </div>
    </div>
</div>
