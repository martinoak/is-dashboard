<div>
    <x-modal wire:model="open" :title="$appointmentId ? 'Edit appointment' : 'Book appointment'">
        <form wire:submit="save" class="space-y-4">
            <div class="grid gap-4 sm:grid-cols-2">
                <x-form.select label="Type" wire:model="type" :options="\App\Enums\AppointmentType::options()" />
                <x-form.input label="Title" wire:model="title" placeholder="Defaults to the type" />
            </div>
            <div class="grid grid-cols-2 gap-4 sm:grid-cols-3">
                <x-form.input label="Date" type="date" wire:model="date" />
                <x-form.input label="Time" type="time" wire:model="time" />
                <x-form.select label="Duration" wire:model="duration" :options="[15 => '15 min', 30 => '30 min', 45 => '45 min', 60 => '1 hour', 90 => '1.5 hours']" class="col-span-2 sm:col-span-1" />
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <x-form.select label="Surrogate" wire:model="surrogateId" :options="$this->surrogateOptions" placeholder="—" />
                <x-form.select label="Intended parents" wire:model="parentId" :options="$this->parentOptions" placeholder="—" />
            </div>
            <x-form.input label="Location" wire:model="location" />
            <x-form.textarea label="Notes" wire:model="notes" rows="2" />

            <div class="flex flex-col-reverse gap-2 pt-2 sm:flex-row sm:justify-between">
                @if ($appointmentId)
                    <x-button variant="ghost" class="text-red-600! hover:bg-red-50! dark:hover:bg-red-500/10!" wire:click="delete" wire:confirm="Cancel this appointment?">Cancel appointment</x-button>
                @else
                    <span></span>
                @endif
                <x-button type="submit">{{ $appointmentId ? 'Save changes' : 'Book' }}</x-button>
            </div>
        </form>
    </x-modal>
</div>
