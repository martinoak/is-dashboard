<div class="w-full max-w-md">
    <div class="rounded-3xl border border-line bg-surface p-6 shadow-xl shadow-zinc-900/5 sm:p-8 dark:shadow-black/20">
        <h1 class="text-2xl font-semibold tracking-tight">Choose a new password</h1>
        <p class="mt-1 text-sm text-ink-soft">Use at least 8 characters. You’ll sign in with it right after.</p>

        <form wire:submit="resetPassword" class="mt-6 space-y-4">
            <x-form.input label="Email" type="email" wire:model="email" autocomplete="email" />
            <x-form.input label="New password" type="password" wire:model="password" autocomplete="new-password" autofocus />
            <x-form.input label="Confirm new password" type="password" wire:model="password_confirmation" autocomplete="new-password" />

            <x-button type="submit" class="w-full" wire:loading.attr="disabled">Update password</x-button>
        </form>
    </div>

    <p class="mt-6 text-center text-sm text-ink-soft">
        <a href="{{ route('password.request') }}" wire:navigate class="font-medium text-brand-600 hover:text-brand-700 dark:text-brand-400">Request a new link</a>
    </p>
</div>
