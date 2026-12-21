@props(['icon' => 'sparkles', 'title', 'description' => null])

<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center px-4 py-10 text-center']) }}>
    <span class="mb-3 grid size-11 place-items-center rounded-full bg-muted text-ink-faint">
        <x-icon :name="$icon" />
    </span>
    <p class="text-sm font-medium text-ink">{{ $title }}</p>
    @if ($description)
        <p class="mt-1 max-w-xs text-sm text-ink-soft">{{ $description }}</p>
    @endif
    {{ $slot }}
</div>
