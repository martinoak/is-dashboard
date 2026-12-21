<div class="mx-auto max-w-3xl">
    <x-page-header
        :title="$form->parent ? 'Edit '.$form->parent->displayName() : 'Add intended parents'"
        :back="$form->parent ? route('admin.parents.show', $form->parent) : route('admin.parents.index')"
    />

    <form wire:submit="save" class="space-y-6">
        <x-card title="Contact">
            <div class="grid gap-4 sm:grid-cols-2">
                <x-form.input label="First name" wire:model="form.first_name" />
                <x-form.input label="Last name" wire:model="form.last_name" />
                <x-form.input label="Partner’s first name" wire:model="form.partner_name" hint="Leave empty for single parents" />
                <x-form.select label="Stage" wire:model="form.stage" :options="\App\Enums\ParentStage::options()" />
                <x-form.input label="Email" type="email" wire:model="form.email" />
                <x-form.input label="Phone" type="tel" wire:model="form.phone" />
                <x-form.input label="City" wire:model="form.city" />
                <x-form.input label="Country" wire:model="form.country" />
            </div>
        </x-card>

        <x-card title="Journey">
            <label class="flex items-center gap-3 text-sm text-ink">
                <input type="checkbox" wire:model="form.embryos_ready" class="size-4 rounded border-line accent-brand-600">
                Embryos are created and ready for transfer
            </label>
            <div class="mt-4">
                <x-form.textarea label="About the family" wire:model="form.bio" rows="5" />
            </div>
        </x-card>

        <div class="flex justify-end gap-2">
            <x-button variant="secondary" :href="$form->parent ? route('admin.parents.show', $form->parent) : route('admin.parents.index')">Cancel</x-button>
            <x-button type="submit">{{ $form->parent ? 'Save changes' : 'Add parents' }}</x-button>
        </div>
    </form>
</div>
