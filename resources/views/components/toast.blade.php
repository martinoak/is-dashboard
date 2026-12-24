{{-- Listens for Livewire `toast` events: $this->dispatch('toast', message: 'Saved'). --}}
<div
    x-data="{
        toasts: [],
        add(message) {
            const id = Date.now() + Math.random();
            this.toasts.push({ id, message, visible: false });
            // Shown a moment later so that the enter transition runs.
            setTimeout(() => this.set(id, true), 20);
            setTimeout(() => this.set(id, false), 4000);
            // Removed only once the leave transition is over.
            setTimeout(() => this.toasts = this.toasts.filter(toast => toast.id !== id), 4400);
        },
        set(id, visible) {
            const toast = this.toasts.find(toast => toast.id === id);
            if (toast) toast.visible = visible;
        },
    }"
    x-on:toast.window="add($event.detail.message)"
    x-init="@if (session('toast')) add(@js(session('toast'))) @endif"
    class="pointer-events-none fixed inset-x-0 bottom-4 z-[60] flex flex-col items-center gap-3 px-4 sm:bottom-8"
    aria-live="polite"
>
    <template x-for="toast in toasts" :key="toast.id">
        <div
            x-show="toast.visible"
            x-transition:enter="transition duration-500 ease-[cubic-bezier(0.34,1.56,0.64,1)] motion-reduce:transition-none"
            x-transition:enter-start="translate-y-8 scale-90 opacity-0"
            x-transition:enter-end="translate-y-0 scale-100 opacity-100"
            x-transition:leave="transition duration-300 ease-in motion-reduce:transition-none"
            x-transition:leave-start="translate-y-0 scale-100 opacity-100"
            x-transition:leave-end="translate-y-4 scale-95 opacity-0"
            class="pointer-events-auto relative flex w-full max-w-sm items-center gap-3 overflow-hidden rounded-2xl border border-line bg-surface px-5 py-4 text-[15px] font-medium text-ink shadow-xl shadow-zinc-900/10 sm:max-w-md dark:bg-muted dark:shadow-black/40"
        >
            <span class="grid size-9 shrink-0 place-items-center rounded-full bg-emerald-500/15 text-emerald-600 motion-safe:animate-toast-pop dark:text-emerald-400">
                <x-icon name="check-circle" class="size-6" />
            </span>
            <span x-text="toast.message"></span>
            <span class="absolute inset-x-0 bottom-0 h-1 origin-left bg-brand-600 motion-safe:animate-toast-progress" aria-hidden="true"></span>
        </div>
    </template>
</div>
