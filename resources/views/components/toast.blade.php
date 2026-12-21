{{-- Listens for Livewire `toast` events: $this->dispatch('toast', message: 'Saved'). --}}
<div
    x-data="{ toasts: [], add(message) { const id = Date.now(); this.toasts.push({ id, message }); setTimeout(() => this.toasts = this.toasts.filter(t => t.id !== id), 3200) } }"
    x-on:toast.window="add($event.detail.message)"
    x-init="@if (session('toast')) add(@js(session('toast'))) @endif"
    class="pointer-events-none fixed inset-x-0 bottom-4 z-[60] flex flex-col items-center gap-2 px-4 sm:bottom-6"
    aria-live="polite"
>
    <template x-for="toast in toasts" :key="toast.id">
        <div x-transition class="pointer-events-auto flex items-center gap-2 rounded-xl bg-zinc-900 px-4 py-2.5 text-sm font-medium text-white shadow-lg dark:bg-white dark:text-zinc-900">
            <x-icon name="check-circle" class="size-[18px] text-emerald-400 dark:text-emerald-600" />
            <span x-text="toast.message"></span>
        </div>
    </template>
</div>
