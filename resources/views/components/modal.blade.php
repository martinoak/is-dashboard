{{--
    Livewire-bound modal: <x-modal wire:model="showForm" title="…">…</x-modal>
    Slides up as a sheet on phones, centered dialog from sm: up.
--}}
@props(['title', 'maxWidth' => 'max-w-lg'])

@php($property = $attributes->wire('model')->value())

<div
    x-data="{ open: $wire.entangle('{{ $property }}') }"
    x-show="open"
    x-on:keydown.escape.window="open = false"
    x-cloak
    class="fixed inset-0 z-50 flex items-end justify-center sm:items-center sm:p-4"
    role="dialog"
    aria-modal="true"
>
    <div x-show="open" x-transition.opacity class="absolute inset-0 bg-zinc-950/40 backdrop-blur-[2px]" x-on:click="open = false"></div>

    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="translate-y-6 opacity-0 sm:translate-y-0 sm:scale-95"
        x-transition:enter-end="translate-y-0 opacity-100 sm:scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="relative max-h-[92dvh] w-full {{ $maxWidth }} overflow-y-auto rounded-t-2xl border border-line bg-surface shadow-2xl sm:rounded-2xl"
    >
        <header class="sticky top-0 z-10 flex items-center justify-between border-b border-line bg-surface px-5 py-4">
            <h2 class="text-base font-semibold text-ink">{{ $title }}</h2>
            <button type="button" x-on:click="open = false" class="rounded-lg p-1 text-ink-faint hover:bg-muted hover:text-ink" aria-label="Close">
                <x-icon name="x" />
            </button>
        </header>
        <div class="p-5">
            {{ $slot }}
        </div>
    </div>
</div>
