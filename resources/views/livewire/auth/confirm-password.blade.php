<div class="w-full max-w-md">
    <div class="rounded-3xl border border-line bg-surface p-6 shadow-xl shadow-zinc-900/5 sm:p-8 dark:shadow-black/20">
        <h1 class="text-2xl font-semibold tracking-tight">Confirm your password</h1>
        <p class="mt-1 text-sm text-ink-soft">This is a secure area. Please enter your password to continue.</p>

        <form method="POST" action="{{ route('password.confirm.store') }}" class="mt-6 space-y-4">
            @csrf
            <x-form.input label="Password" type="password" name="password" autocomplete="current-password" autofocus />
            <x-button type="submit" class="w-full">Confirm</x-button>
        </form>
    </div>

    <p class="mt-6 text-center text-sm text-ink-soft">
        <a href="{{ route('home') }}" class="font-medium text-brand-600 hover:text-brand-700 dark:text-brand-400">Cancel</a>
    </p>
</div>
