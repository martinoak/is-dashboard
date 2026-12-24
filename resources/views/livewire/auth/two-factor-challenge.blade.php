<div class="w-full max-w-md">
    <div class="rounded-3xl border border-line bg-surface p-6 shadow-xl shadow-zinc-900/5 sm:p-8 dark:shadow-black/20">
        <h1 class="text-2xl font-semibold tracking-tight">Two-factor code</h1>
        <p class="mt-1 text-sm text-ink-soft">{{ $useRecoveryCode ? 'Enter one of your recovery codes.' : 'Enter the code from your authenticator app.' }}</p>

        <form method="POST" action="{{ route('two-factor.login.store') }}" class="mt-6 space-y-4">
            @csrf
            @if ($useRecoveryCode)
                <x-form.input wire:key="recovery-code" label="Recovery code" name="recovery_code" autocomplete="off" autofocus />
            @else
                <x-form.input wire:key="code" label="Code" name="code" inputmode="numeric" autocomplete="one-time-code" autofocus />
            @endif
            <x-button type="submit" class="w-full">Continue</x-button>
        </form>

        <button type="button" wire:click="$toggle('useRecoveryCode')" class="mt-4 text-sm font-medium text-brand-600 hover:text-brand-700 dark:text-brand-400">
            {{ $useRecoveryCode ? 'Use an authenticator code' : 'Use a recovery code' }}
        </button>
    </div>
</div>
