@props(['initials', 'size' => 'md'])

@php
    $palette = [
        'bg-brand-100 text-brand-700 dark:bg-brand-500/15 dark:text-brand-300',
        'bg-sky-100 text-sky-700 dark:bg-sky-500/15 dark:text-sky-300',
        'bg-violet-100 text-violet-700 dark:bg-violet-500/15 dark:text-violet-300',
        'bg-amber-100 text-amber-800 dark:bg-amber-500/15 dark:text-amber-300',
        'bg-teal-100 text-teal-700 dark:bg-teal-500/15 dark:text-teal-300',
    ];
    $sizes = ['sm' => 'size-7 text-[11px]', 'md' => 'size-9 text-xs', 'lg' => 'size-14 text-lg'];
    $color = $palette[crc32($initials) % count($palette)];
@endphp

<span {{ $attributes->merge(['class' => "inline-grid shrink-0 place-items-center rounded-full font-semibold uppercase {$color} {$sizes[$size]}"]) }}>{{ $initials }}</span>
