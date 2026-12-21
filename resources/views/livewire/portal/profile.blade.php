@php($isSurrogate = $this->profile instanceof \App\Models\Surrogate)

<div class="mx-auto max-w-3xl">
    <x-page-header title="My profile" :description="$isSurrogate ? 'Your bio is shared with intended parents once you’re approved.' : 'Keep your contact details current so we can reach you.'" />

    <div class="space-y-6">
        <form wire:submit="save">
            <x-card title="Contact & bio">
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-form.input label="Name" :value="$this->profile->fullName()" disabled hint="Contact your coordinator to change your name or email." />
                    <x-form.input label="Email" :value="$this->profile->email" disabled />
                    @unless ($isSurrogate)
                        <x-form.input label="Partner’s first name" wire:model="partner_name" />
                    @endunless
                    <x-form.input label="Phone" type="tel" wire:model="phone" />
                    <x-form.input label="City" wire:model="city" />
                    <x-form.input :label="$isSurrogate ? 'State' : 'Country'" wire:model="region" />
                    <div class="sm:col-span-2">
                        <x-form.textarea :label="$isSurrogate ? 'About me' : 'About our family'" wire:model="bio" rows="5" />
                    </div>
                </div>
                <div class="mt-5 flex justify-end">
                    <x-button type="submit">Save profile</x-button>
                </div>
            </x-card>
        </form>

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
    </div>
</div>
