<x-card title="Contact">
    <ul class="space-y-3 text-sm">
        <li class="flex items-center gap-3"><x-icon name="mail" class="size-4 text-ink-faint" /><a href="mailto:{{ $profile->email }}" class="truncate text-ink hover:text-brand-600 dark:hover:text-brand-300">{{ $profile->email }}</a></li>
        <li class="flex items-center gap-3"><x-icon name="phone" class="size-4 text-ink-faint" />@if ($profile->phone)<a href="tel:{{ $profile->phone }}" class="text-ink hover:text-brand-600 dark:hover:text-brand-300">{{ $profile->phone }}</a>@else<span class="text-ink-faint">—</span>@endif</li>
        <li class="flex items-center gap-3"><x-icon name="map-pin" class="size-4 text-ink-faint" /><span class="text-ink">{{ $profile->location() ?: '—' }}</span></li>
        <li class="flex items-center gap-3"><x-icon name="clock" class="size-4 text-ink-faint" /><span class="text-ink-soft">Added {{ $profile->created_at->format('M j, Y') }}</span></li>
    </ul>
</x-card>
