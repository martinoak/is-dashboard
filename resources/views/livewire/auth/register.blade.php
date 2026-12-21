<div class="w-full max-w-lg">
    <div class="rounded-3xl border border-line bg-surface p-6 shadow-xl shadow-zinc-900/5 sm:p-8 dark:shadow-black/20">
        <h1 class="text-2xl font-semibold tracking-tight">Start your journey</h1>
        <p class="mt-1 text-sm text-ink-soft">Create your portal account. Our team will reach out within one business day.</p>

        <form wire:submit="register" class="mt-6 space-y-4">
            <fieldset>
                <legend class="mb-1.5 text-sm font-medium text-ink">I am…</legend>
                <div class="grid grid-cols-2 gap-3">
                    @foreach (['surrogate' => ['A surrogate', 'Apply to carry for a family', 'heart'], 'parent' => ['Intended parent(s)', 'Build your family with us', 'users']] as $value => [$optionLabel, $optionHint, $optionIcon])
                        <label @class([
                            'flex cursor-pointer flex-col gap-1 rounded-2xl border p-3.5 transition',
                            'border-brand-500 bg-brand-50 ring-3 ring-brand-500/15 dark:bg-brand-500/10' => $role === $value,
                            'border-line hover:border-brand-300 dark:hover:border-brand-500/40' => $role !== $value,
                        ])>
                            <input type="radio" wire:model.live="role" value="{{ $value }}" class="sr-only">
                            <x-icon :name="$optionIcon" class="text-brand-600 dark:text-brand-400" />
                            <span class="text-sm font-semibold text-ink">{{ $optionLabel }}</span>
                            <span class="text-xs text-ink-soft">{{ $optionHint }}</span>
                        </label>
                    @endforeach
                </div>
            </fieldset>

            <div class="grid gap-4 sm:grid-cols-2">
                <x-form.input label="First name" wire:model="first_name" autocomplete="given-name" />
                <x-form.input label="Last name" wire:model="last_name" autocomplete="family-name" />
            </div>
            <x-form.input label="Email" type="email" wire:model="email" autocomplete="email" />
            <x-form.input label="Phone" type="tel" wire:model="phone" autocomplete="tel" hint="Optional" />
            <div class="grid gap-4 sm:grid-cols-2">
                <x-form.input label="Password" type="password" wire:model="password" autocomplete="new-password" />
                <x-form.input label="Confirm password" type="password" wire:model="password_confirmation" autocomplete="new-password" />
            </div>

            <x-button type="submit" class="w-full" wire:loading.attr="disabled">Create account</x-button>
        </form>
    </div>

    <p class="mt-6 text-center text-sm text-ink-soft">
        Already have an account?
        <a href="{{ route('login') }}" wire:navigate class="font-medium text-brand-600 hover:text-brand-700 dark:text-brand-400">Sign in</a>
    </p>
</div>
