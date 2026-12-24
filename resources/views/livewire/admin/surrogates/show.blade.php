<div>
    <a href="{{ route('admin.surrogates.index') }}" wire:navigate class="mb-4 inline-flex items-center gap-1 text-sm text-ink-soft hover:text-ink">
        <x-icon name="arrow-left" class="size-4" /> Surrogates
    </a>

    @include('livewire.admin.partials.profile-header', [
        'profile' => $surrogate,
        'stageOptions' => \App\Enums\SurrogateStage::options(),
        'editUrl' => route('admin.surrogates.edit', $surrogate),
        'subtitle' => collect([$surrogate->age() ? $surrogate->age().' years' : null, $surrogate->location()])->filter()->implode(' · '),
    ])

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            @include('livewire.admin.partials.journey-card', ['journey' => $surrogate->activeJourney, 'partner' => $surrogate->activeJourney?->intendedParent, 'canMatch' => $surrogate->isAvailableForMatching(), 'matchQuery' => ['surrogate' => $surrogate->id]])

            @if ($surrogate->interestedParents->isNotEmpty())
                <x-card title="Interested families" description="Expressed interest from the parent portal" :padded="false">
                    <ul class="divide-y divide-line">
                        @foreach ($surrogate->interestedParents as $interestedParent)
                            <li class="flex items-center gap-3 px-4 py-3 sm:px-5">
                                <x-avatar :initials="$interestedParent->initials()" size="sm" />
                                <div class="min-w-0 flex-1">
                                    <a href="{{ $interestedParent->adminUrl() }}" wire:navigate class="text-sm font-medium text-ink hover:text-brand-600 dark:hover:text-brand-300">{{ $interestedParent->displayName() }}</a>
                                    <p class="text-xs text-ink-faint">{{ $interestedParent->pivot->created_at->diffForHumans() }}</p>
                                </div>
                                @if ($surrogate->isAvailableForMatching() && $interestedParent->stage === \App\Enums\ParentStage::Matching)
                                    <x-button size="sm" variant="secondary" icon="link" :href="route('admin.journeys.index', ['surrogate' => $surrogate->id, 'parent' => $interestedParent->id, 'create' => 1])">Match</x-button>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </x-card>
            @endif

            <x-card title="Profile">
                <dl class="grid grid-cols-2 gap-x-6 gap-y-4 text-sm sm:grid-cols-3">
                    <div><dt class="text-ink-faint">Date of birth</dt><dd class="mt-0.5 font-medium text-ink">{{ $surrogate->date_of_birth?->format('M j, Y') ?? '—' }}</dd></div>
                    <div><dt class="text-ink-faint">BMI</dt><dd class="mt-0.5 font-medium text-ink">{{ $surrogate->bmi ?? '—' }}</dd></div>
                    <div><dt class="text-ink-faint">Previous births</dt><dd class="mt-0.5 font-medium text-ink">{{ $surrogate->previous_births }}</dd></div>
                </dl>
                @if ($surrogate->bio)
                    <p class="mt-5 border-t border-line pt-4 text-sm leading-relaxed text-ink-soft">{{ $surrogate->bio }}</p>
                @endif
            </x-card>

            <x-card title="Questionnaire" :description="$surrogate->questionnaire_submitted_at ? 'Sent '.$surrogate->questionnaire_submitted_at->format('M j, Y') : null">
                @if ($surrogate->questionnaire_submitted_at)
                    <dl class="space-y-4 text-sm">
                        @foreach (\App\Support\SurrogateQuestionnaire::questions() as $key => $question)
                            <div wire:key="answer-{{ $key }}">
                                <dt class="text-ink-faint">{{ $question['label'] }}</dt>
                                <dd class="mt-0.5 font-medium whitespace-pre-line text-ink">{{ implode(', ', (array) ($surrogate->questionnaire[$key] ?? [])) ?: '—' }}</dd>
                            </div>
                        @endforeach
                    </dl>
                @else
                    <p class="text-sm text-ink-soft">Not filled in yet.</p>
                @endif
            </x-card>

            <livewire:shared.task-list taskable-type="surrogate" :taskable-id="$surrogate->id" :key="'tasks-surrogate-'.$surrogate->id" />
            <livewire:shared.notes-feed notable-type="surrogate" :notable-id="$surrogate->id" :key="'notes-surrogate-'.$surrogate->id" />
        </div>

        <div class="space-y-6">
            @include('livewire.admin.partials.contact-card', ['profile' => $surrogate])
            <livewire:admin.portal-access profile-type="surrogate" :profile-id="$surrogate->id" :key="'portal-surrogate-'.$surrogate->id" />
            @include('livewire.admin.partials.appointments-card', ['appointments' => $this->appointments, 'bookParams' => ['surrogateId' => $surrogate->id]])
        </div>
    </div>

    <div class="mt-8 flex justify-end">
        <button type="button" wire:click="delete" wire:confirm="Delete {{ $surrogate->displayName() }} and all related matches, to-dos and appointments?" class="text-sm text-ink-faint hover:text-red-600">Delete surrogate</button>
    </div>

    <livewire:shared.appointment-form />
</div>
