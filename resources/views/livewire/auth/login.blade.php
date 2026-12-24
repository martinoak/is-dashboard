<div class="w-full max-w-md">
    <div class="rounded-3xl border border-line bg-surface p-6 shadow-xl shadow-zinc-900/5 sm:p-8 dark:shadow-black/20">
        <h1 class="text-2xl font-semibold tracking-tight">Welcome back</h1>
        <p class="mt-1 text-sm text-ink-soft">Sign in to your agency workspace or family portal.</p>

        <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-4">
            @csrf
            <x-form.input label="Email" type="email" name="email" wire:model="email" autocomplete="email" autofocus />
            <div>
                <x-form.input label="Password" type="password" name="password" wire:model="password" autocomplete="current-password" />
                <a href="{{ route('password.request') }}" wire:navigate class="mt-1.5 inline-block text-xs font-medium text-brand-600 hover:text-brand-700 dark:text-brand-400">Forgot password?</a>
            </div>

            <label class="flex items-center gap-2 text-sm text-ink-soft">
                <input type="checkbox" id="remember" name="remember" class="size-4 rounded border-line accent-brand-600">
                Keep me signed in
            </label>

            <x-button type="submit" class="w-full">Sign in</x-button>
        </form>

        @if (\Laravel\Fortify\Features::canManagePasskeys())
            <div
                class="mt-3"
                x-data="{
                    error: '',
                    async signIn() {
                        this.error = '';
                        try {
                            const response = await window.Passkeys.verify({ remember: document.getElementById('remember').checked });
                            window.location.href = response.redirect;
                        } catch (exception) {
                            this.error = exception.message;
                        }
                    },
                }"
            >
                <x-button variant="secondary" icon="key" class="w-full" x-on:click="signIn">Sign in with a passkey</x-button>
                <p x-show="error" x-text="error" x-cloak class="mt-2 text-xs text-red-600 dark:text-red-400"></p>
            </div>
        @endif

        @unless (app()->isProduction())
            <div class="mt-6 rounded-2xl bg-muted p-4">
                <p class="text-xs font-semibold uppercase tracking-wide text-ink-faint">Demo accounts</p>
                <div class="mt-3 grid grid-cols-1 gap-2 sm:grid-cols-3">
                    @foreach (['admin@example.com' => ['Agency', 'home'], 'ava@example.com' => ['Surrogate', 'heart'], 'james@example.com' => ['Parents', 'users']] as $demoEmail => [$demoLabel, $demoIcon])
                        <button type="button" wire:click="fillDemo('{{ $demoEmail }}')" class="flex items-center justify-center gap-2 rounded-xl border border-line bg-surface px-3 py-2 text-sm font-medium text-ink-soft transition hover:border-brand-300 hover:text-ink dark:hover:border-brand-500/40">
                            <x-icon :name="$demoIcon" class="size-4 text-brand-500" /> {{ $demoLabel }}
                        </button>
                    @endforeach
                </div>
            </div>
        @endunless
    </div>

    <p class="mt-6 text-center text-sm text-ink-soft">
        New here?
        <a href="{{ route('register') }}" wire:navigate class="font-medium text-brand-600 hover:text-brand-700 dark:text-brand-400">Start your journey</a>
    </p>
</div>
