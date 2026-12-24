<div class="w-full max-w-md">
    <div class="rounded-3xl border border-line bg-surface p-6 shadow-xl shadow-zinc-900/5 sm:p-8 dark:shadow-black/20">
        <h1 class="text-2xl font-semibold tracking-tight">Welcome</h1>
        <p class="mt-1 text-sm text-ink-soft">Choose a password for your account. The questionnaire comes next.</p>

        <form wire:submit="accept" class="mt-6 space-y-4">
            <x-form.input label="Password" type="password" wire:model="password" autocomplete="new-password" autofocus />
            <x-form.input label="Confirm password" type="password" wire:model="password_confirmation" autocomplete="new-password" />
            <x-button type="submit" class="w-full" wire:loading.attr="disabled">Continue</x-button>
        </form>
    </div>
</div>
