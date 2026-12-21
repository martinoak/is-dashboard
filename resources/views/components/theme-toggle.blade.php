<div
    x-data="{ theme: window.currentTheme() }"
    {{ $attributes->merge(['class' => 'inline-flex items-center gap-0.5 rounded-xl border border-line bg-muted p-0.5']) }}
    role="radiogroup"
    aria-label="Color theme"
>
    @foreach (['light' => 'sun', 'system' => 'desktop', 'dark' => 'moon'] as $theme => $icon)
        <button
            type="button"
            role="radio"
            x-on:click="theme = '{{ $theme }}'; window.setTheme(theme)"
            x-bind:aria-checked="theme === '{{ $theme }}'"
            x-bind:class="theme === '{{ $theme }}' ? 'bg-surface text-ink shadow-xs' : 'text-ink-faint hover:text-ink'"
            class="grid size-7 place-items-center rounded-lg transition"
            title="{{ ucfirst($theme) }}"
        >
            <x-icon :name="$icon" class="size-4" />
        </button>
    @endforeach
</div>
