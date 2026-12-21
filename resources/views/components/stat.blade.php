@props(['label', 'value', 'icon', 'href' => null, 'hint' => null])

<a href="{{ $href }}" wire:navigate class="group flex items-center gap-4 rounded-2xl border border-line bg-surface p-4 shadow-xs transition hover:border-brand-300 dark:hover:border-brand-500/30">
    <span class="grid size-11 place-items-center rounded-xl bg-brand-50 text-brand-600 transition group-hover:bg-brand-100 dark:bg-brand-500/10 dark:group-hover:bg-brand-500/15 dark:text-brand-300">
        <x-icon :name="$icon" />
    </span>
    <span class="min-w-0">
        <span class="block text-xs font-medium uppercase tracking-wide text-ink-faint">{{ $label }}</span>
        <span class="block text-2xl font-semibold tabular-nums text-ink">{{ $value }}</span>
        @if ($hint)
            <span class="block truncate text-xs text-ink-soft">{{ $hint }}</span>
        @endif
    </span>
</a>
