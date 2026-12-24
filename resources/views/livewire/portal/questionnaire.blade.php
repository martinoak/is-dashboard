<div class="mx-auto max-w-5xl">
    <x-page-header title="Surrogate questionnaire" description="This is the first step towards helping a lovely couple." />

    @if ($this->surrogate->questionnaire_submitted_at)
        <x-card>
            <div class="flex items-start gap-4">
                <span class="grid size-12 shrink-0 place-items-center rounded-2xl bg-brand-50 text-brand-600 dark:bg-brand-500/10 dark:text-brand-300"><x-icon name="check" class="size-6" /></span>
                <div>
                    <p class="font-semibold text-ink">Questionnaire sent on {{ $this->surrogate->questionnaire_submitted_at->format('M j, Y') }}</p>
                    <p class="mt-1 text-sm leading-relaxed text-ink-soft">Thank you for your passion and interest in helping a couple on their journey to parenthood. Our team will get in touch with you shortly. If you don’t hear from us within 24 hours, please check your spam and voice mail.</p>
                    <x-button variant="secondary" class="mt-4" :href="route('portal.dashboard')">Back to my journey</x-button>
                </div>
            </div>
        </x-card>
    @else
        <x-card>
            <form wire:submit="submit" class="space-y-6" novalidate>
                @if ($errors->any())
                    <p class="rounded-xl border border-red-500 px-3 py-2 text-sm text-red-600 dark:text-red-400" role="alert">Some answers are missing or need another look. They are marked below.</p>
                @endif

                @foreach (\App\Support\SurrogateQuestionnaire::questions() as $key => $question)
                    @php($label = $question['label'].($question['required'] ? '' : ' (optional)'))

                    <div wire:key="question-{{ $key }}">
                        @if ($question['type'] === 'textarea')
                            <x-form.textarea :label="$label" wire:model="answers.{{ $key }}" name="{{ $key }}" />
                        @elseif ($question['type'] === 'choice' || $question['type'] === 'sources')
                            <fieldset>
                                <legend class="mb-2 text-sm font-medium text-ink">{{ $label }}</legend>
                                <div @class(['grid gap-3', 'grid-cols-3' => $question['type'] === 'choice', 'grid-cols-2 sm:grid-cols-5' => $question['type'] === 'sources'])>
                                    @foreach ($question['type'] === 'choice' ? \App\Support\SurrogateQuestionnaire::YES_NO_OPTIONS : \App\Support\SurrogateQuestionnaire::REFERRAL_SOURCES as $option)
                                        {{-- The input covers the whole tile, so it stays clickable and keyboard accessible. --}}
                                        <label class="relative flex items-center justify-center rounded-xl border border-line bg-surface p-3 text-center text-sm font-medium text-ink shadow-xs transition hover:border-brand-300 has-checked:border-brand-600 has-checked:bg-brand-600 has-checked:text-white has-focus-visible:outline-2 has-focus-visible:outline-offset-2 has-focus-visible:outline-brand-600 dark:bg-muted/50 dark:hover:border-brand-500/40" wire:key="option-{{ $key }}-{{ $option }}">
                                            @if ($question['type'] === 'choice')
                                                <input type="radio" wire:model.live="answers.{{ $key }}" name="{{ $key }}" value="{{ $option }}" class="absolute inset-0 appearance-none focus:outline-none">
                                            @else
                                                <input type="checkbox" wire:model="answers.{{ $key }}" name="{{ $key }}[]" value="{{ $option }}" class="absolute inset-0 appearance-none focus:outline-none">
                                            @endif
                                            <span>{{ $option }}</span>
                                        </label>
                                    @endforeach
                                </div>
                                @error('answers.'.$key)
                                    <span class="mt-1 block text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
                                @enderror
                                @if ($question['type'] === 'choice' && ($answers[$key] ?? '') === 'Other')
                                    <div class="mt-2">
                                        <x-form.input wire:model="other.{{ $key }}" placeholder="Please explain" aria-label="Please explain: {{ $question['label'] }}" />
                                    </div>
                                @endif
                            </fieldset>
                        @elseif ($key === 'email')
                            <x-form.input :label="$label" type="email" name="email" autocomplete="email" wire:model="answers.{{ $key }}" readonly hint="The email you signed up with" />
                        @else
                            {{-- name and autocomplete let browsers and password managers recognise the field. --}}
                            <x-form.input :label="$label" wire:model="answers.{{ $key }}" name="{{ $key }}" :type="$key === 'cellphone' ? 'tel' : 'text'" :autocomplete="['first_name' => 'given-name', 'middle_name' => 'additional-name', 'last_name' => 'family-name', 'cellphone' => 'tel'][$key] ?? null" :inputmode="$question['type'] === 'number' ? 'numeric' : null" />
                        @endif
                    </div>
                @endforeach

                <x-button type="submit" class="w-full" wire:loading.attr="disabled">Send questionnaire</x-button>
            </form>
        </x-card>
    @endif
</div>
