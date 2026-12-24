@php($user = auth()->user())

<div class="mx-auto max-w-3xl">
    <x-page-header title="Security" description="How you sign in to your account." />

    <div class="space-y-6">
        <form wire:submit="updatePassword">
            <x-card title="Password">
                <div class="grid gap-4 sm:grid-cols-3">
                    <x-form.input label="Current password" type="password" wire:model="current_password" autocomplete="current-password" />
                    <x-form.input label="New password" type="password" wire:model="password" autocomplete="new-password" />
                    <x-form.input label="Confirm" type="password" wire:model="password_confirmation" autocomplete="new-password" />
                </div>
                <div class="mt-5 flex justify-end">
                    <x-button type="submit" variant="secondary">Update password</x-button>
                </div>
            </x-card>
        </form>

        @if (\Laravel\Fortify\Features::canManageTwoFactorAuthentication())
            <x-card title="Two-factor authentication" description="A code from an authenticator app, asked for after your password.">
                @if ($user->hasEnabledTwoFactorAuthentication())
                    <p class="text-sm text-ink">Two-factor authentication is <strong>on</strong>.</p>

                    @if ($showRecoveryCodes)
                        <p class="mt-4 text-sm text-ink-soft">Keep these recovery codes somewhere safe. Each one signs you in once if you lose your phone.</p>
                        <ul class="mt-2 grid gap-1 rounded-xl bg-muted p-4 font-mono text-sm text-ink sm:grid-cols-2">
                            @foreach ($user->recoveryCodes() as $recoveryCode)
                                <li wire:key="recovery-{{ $recoveryCode }}">{{ $recoveryCode }}</li>
                            @endforeach
                        </ul>
                    @endif

                    <div class="mt-5 flex flex-wrap gap-2">
                        @unless ($showRecoveryCodes)
                            <x-button variant="secondary" wire:click="$set('showRecoveryCodes', true)">Show recovery codes</x-button>
                        @endunless
                        <x-button variant="secondary" wire:click="regenerateRecoveryCodes">New recovery codes</x-button>
                        <x-button variant="danger" wire:click="disableTwoFactor" wire:confirm="Turn off two-factor authentication?">Turn off</x-button>
                    </div>
                @elseif ($user->two_factor_secret)
                    <p class="text-sm text-ink-soft">Scan this with your authenticator app, then enter the code it shows.</p>
                    <div class="mt-4 inline-block rounded-xl bg-white p-3">{!! $user->twoFactorQrCodeSvg() !!}</div>
                    <p class="mt-2 text-xs text-ink-faint">Or type this key: <span class="font-mono">{{ \Laravel\Fortify\Fortify::currentEncrypter()->decrypt($user->two_factor_secret) }}</span></p>
                    <form wire:submit="confirmTwoFactor" class="mt-4 flex flex-wrap items-start gap-2">
                        <x-form.input wire:model="code" inputmode="numeric" autocomplete="one-time-code" placeholder="6-digit code" aria-label="Code" />
                        <x-button type="submit">Confirm</x-button>
                        <x-button variant="ghost" wire:click="disableTwoFactor">Cancel</x-button>
                    </form>
                @else
                    <p class="text-sm text-ink-soft">Two-factor authentication is off.</p>
                    <x-button class="mt-4" wire:click="enableTwoFactor">Set up</x-button>
                @endif
            </x-card>
        @endif

        @if (\Laravel\Fortify\Features::canManagePasskeys())
            <x-card title="Passkeys" description="Sign in with your fingerprint, face or device PIN.">
                <ul class="divide-y divide-line">
                    @forelse ($this->passkeys as $passkey)
                        <li wire:key="passkey-{{ $passkey->id }}" class="flex items-center justify-between gap-3 py-2 text-sm">
                            <span class="text-ink">{{ $passkey->name }} <span class="text-ink-faint">· added {{ $passkey->created_at->format('M j, Y') }}</span></span>
                            <x-button size="sm" variant="ghost" wire:click="deletePasskey({{ $passkey->id }})" wire:confirm="Remove this passkey?">Remove</x-button>
                        </li>
                    @empty
                        <li class="py-2 text-sm text-ink-soft">No passkeys yet.</li>
                    @endforelse
                </ul>

                <div
                    wire:ignore
                    class="mt-4"
                    x-data="{
                        name: '',
                        error: '',
                        busy: false,
                        async add() {
                            this.busy = true;
                            this.error = '';
                            try {
                                await window.Passkeys.register({ name: this.name });
                                this.name = '';
                                $wire.$refresh();
                            } catch (exception) {
                                this.error = exception.message;
                            }
                            this.busy = false;
                        },
                    }"
                >
                    <form x-on:submit.prevent="add" class="flex flex-wrap items-start gap-2">
                        <x-form.input x-model="name" placeholder="Name, e.g. My laptop" aria-label="Passkey name" required />
                        <x-button type="submit" x-bind:disabled="busy">Add passkey</x-button>
                    </form>
                    <p x-show="error" x-text="error" class="mt-2 text-xs text-red-600 dark:text-red-400"></p>
                </div>
            </x-card>
        @endif
    </div>
</div>
