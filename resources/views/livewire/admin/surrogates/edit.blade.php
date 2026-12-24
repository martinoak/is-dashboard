<div class="mx-auto max-w-3xl">
    <x-page-header
        :title="$form->surrogate ? 'Edit '.$form->surrogate->displayName() : 'Add surrogate'"
        :back="$form->surrogate ? route('admin.surrogates.show', $form->surrogate) : route('admin.surrogates.index')"
    />

    <form wire:submit="save" class="space-y-6">
        @if (! $form->surrogate)
            <x-card title="Invite a surrogate" description="They get an email to choose a password and fill in the questionnaire.">
                <div class="grid gap-4 sm:grid-cols-2">
                    <x-form.input label="First name" wire:model="form.first_name" />
                    <x-form.input label="Last name" wire:model="form.last_name" />
                    <div class="sm:col-span-2">
                        <x-form.input label="Email" type="email" wire:model="form.email" />
                    </div>
                </div>
            </x-card>
        @else
        <x-card title="Personal details">
            <div class="grid gap-4 sm:grid-cols-2">
                <x-form.input label="First name" wire:model="form.first_name" />
                <x-form.input label="Last name" wire:model="form.last_name" />
                <x-form.input label="Email" type="email" wire:model="form.email" />
                <x-form.input label="Phone" type="tel" wire:model="form.phone" />
                <x-form.input label="Date of birth" type="date" wire:model="form.date_of_birth" />
                <x-form.select label="Stage" wire:model="form.stage" :options="\App\Enums\SurrogateStage::options()" />
                <x-form.input label="City" wire:model="form.city" />
                <x-form.input label="State" wire:model="form.state" />
            </div>
        </x-card>

        <x-card title="Medical">
            <div class="grid gap-4 sm:grid-cols-2">
                <x-form.input label="BMI" type="number" step="0.1" wire:model="form.bmi" />
                <x-form.input label="Previous births" type="number" min="0" wire:model="form.previous_births" />
            </div>
        </x-card>

        <x-card title="About">
            <x-form.textarea label="Bio (shared with intended parents)" wire:model="form.bio" rows="5" />
        </x-card>

        @endif

        <div class="flex justify-end gap-2">
            <x-button variant="secondary" :href="$form->surrogate ? route('admin.surrogates.show', $form->surrogate) : route('admin.surrogates.index')">Cancel</x-button>
            <x-button type="submit">{{ $form->surrogate ? 'Save changes' : 'Send invitation' }}</x-button>
        </div>
    </form>
</div>
