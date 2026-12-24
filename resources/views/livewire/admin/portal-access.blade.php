<x-card title="Portal access">
    @if ($this->profile->hasPortalAccess())
        <div class="flex items-center gap-3">
            <span class="grid size-9 place-items-center rounded-full bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10 dark:text-emerald-400"><x-icon name="check" class="size-4" /></span>
            <div class="min-w-0 flex-1">
                <p class="text-sm font-medium text-ink">Active</p>
                <p class="truncate text-xs text-ink-faint">Signs in as {{ $this->profile->user->email }}</p>
            </div>
        </div>
        <x-button variant="secondary" icon="chat" class="mt-4 w-full" :href="route('admin.messages', ['client' => $this->profile->user_id])">Send message</x-button>
        @if ($this->profile->user->isSurrogate() && ! $this->profile->user->hasVerifiedEmail())
            <p class="mt-4 text-xs text-ink-faint">Email not confirmed yet.</p>
            <x-button variant="ghost" icon="mail" class="mt-1 w-full" wire:click="resendInvitation">Send invitation again</x-button>
        @endif
    @else
        <p class="text-sm text-ink-soft">{{ $this->profile->first_name }} can’t sign in yet. Create a login so they can follow their journey and message your team.</p>
        <x-button variant="secondary" icon="key" class="mt-4 w-full" wire:click="openForm">Grant portal access</x-button>

        <x-modal wire:model="showForm" title="Grant portal access">
            <form wire:submit="grant" class="space-y-4">
                <p class="text-sm text-ink-soft">
                    {{ $this->profile->fullName() }} will sign in with <strong class="text-ink">{{ $this->profile->email }}</strong>.
                    Share the temporary password with them securely.
                </p>
                <x-form.input label="Temporary password" wire:model="password" class="font-mono" />
                <div class="flex justify-end">
                    <x-button type="submit">Create login</x-button>
                </div>
            </form>
        </x-modal>
    @endif
</x-card>
