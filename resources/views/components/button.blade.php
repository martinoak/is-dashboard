@props(['variant' => 'primary', 'size' => 'md', 'href' => null, 'icon' => null])

@php
    $variants = [
        'primary' => 'bg-brand-600 text-white shadow-sm shadow-brand-600/20 hover:bg-brand-700 focus-visible:outline-brand-600',
        'secondary' => 'border border-line bg-surface text-ink shadow-xs hover:bg-muted focus-visible:outline-brand-600',
        'ghost' => 'text-ink-soft hover:bg-muted hover:text-ink focus-visible:outline-brand-600',
        'danger' => 'bg-red-600 text-white shadow-sm hover:bg-red-700 focus-visible:outline-red-600',
    ];
    $sizes = [
        'sm' => 'h-8 gap-1.5 rounded-lg px-2.5 text-xs',
        'md' => 'h-10 gap-2 rounded-xl px-4 text-sm',
    ];
    $classes = 'inline-flex shrink-0 items-center justify-center font-medium transition focus-visible:outline-2 focus-visible:outline-offset-2 disabled:pointer-events-none disabled:opacity-60 '
        .$variants[$variant].' '.$sizes[$size];
@endphp

@if ($href)
    <a href="{{ $href }}" wire:navigate {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon)<x-icon :name="$icon" @class(['size-4' => $size === 'sm', 'size-[18px]' => $size === 'md']) />@endif
        {{ $slot }}
    </a>
@else
    <button {{ $attributes->merge(['type' => 'button', 'class' => $classes]) }}>
        @if ($icon)<x-icon :name="$icon" @class(['size-4' => $size === 'sm', 'size-[18px]' => $size === 'md']) />@endif
        {{ $slot }}
    </button>
@endif
