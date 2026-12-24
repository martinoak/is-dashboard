<div class="w-full max-w-md">
    <div class="rounded-3xl border border-line bg-surface p-6 shadow-xl shadow-zinc-900/5 sm:p-8 dark:shadow-black/20">
        <span class="grid size-12 place-items-center rounded-2xl bg-brand-50 text-brand-600 dark:bg-brand-500/10 dark:text-brand-300">
            <x-icon name="mail" class="size-6" />
        </span>
        <h1 class="mt-4 text-2xl font-semibold tracking-tight">Verify your email</h1>
        <p class="mt-2 text-sm text-ink-soft">We sent a link to <strong class="text-ink">{{ auth()->user()->email }}</strong>. Click it to continue.</p>

        @if (session('status') === 'verification-link-sent')
            <p class="mt-3 text-sm font-medium text-brand-600 dark:text-brand-400" role="status">A new link is on its way.</p>
        @endif

        <form method="POST" action="{{ route('verification.send') }}" class="mt-6">
            @csrf
            <x-button type="submit" class="w-full">Send the link again</x-button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="mt-3 text-center">
            @csrf
            <button type="submit" class="text-sm text-ink-soft hover:text-ink">Sign out</button>
        </form>
    </div>
</div>
