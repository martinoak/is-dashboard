<div class="w-full max-w-md">
    <div class="rounded-3xl border border-line bg-surface p-6 shadow-xl shadow-zinc-900/5 sm:p-8 dark:shadow-black/20">
        @if ($linkRequested)
            <span class="grid size-12 place-items-center rounded-2xl bg-brand-50 text-brand-600 dark:bg-brand-500/10 dark:text-brand-300">
                <x-icon name="mail" class="size-6" />
            </span>
            <h1 class="mt-4 text-2xl font-semibold tracking-tight">Check your inbox</h1>
            <p class="mt-2 text-sm text-ink-soft">
                If an account exists for <strong class="text-ink">{{ $email }}</strong>, we’ve sent a link to choose a new password.
                It expires in {{ config('auth.passwords.users.expire') }} minutes.
            </p>
            <p class="mt-4 text-sm text-ink-soft">
                Nothing arrived? Check your spam folder or
                <button type="button" wire:click="$set('linkRequested', false)" class="font-medium text-brand-600 hover:text-brand-700 dark:text-brand-400">try again</button>.
            </p>
        @else
            <h1 class="text-2xl font-semibold tracking-tight">Forgot your password?</h1>
            <p class="mt-1 text-sm text-ink-soft">Enter your email and we’ll send you a link to choose a new one.</p>

            <form wire:submit="sendResetLink" class="mt-6 space-y-4">
                <x-form.input label="Email" type="email" wire:model="email" autocomplete="email" autofocus />

                <x-button type="submit" class="w-full" wire:loading.attr="disabled">
                    <span wire:loading.remove wire:target="sendResetLink">Send reset link</span>
                    <span wire:loading wire:target="sendResetLink">Sending…</span>
                </x-button>
            </form>
        @endif
    </div>

    <p class="mt-6 text-center text-sm text-ink-soft">
        Remembered it?
        <a href="{{ route('login') }}" wire:navigate class="font-medium text-brand-600 hover:text-brand-700 dark:text-brand-400">Back to sign in</a>
    </p>
</div>
