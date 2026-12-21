@props(['title' => null, 'description' => null, 'padded' => true])

<section {{ $attributes->merge(['class' => 'rounded-2xl border border-line bg-surface shadow-xs']) }}>
    @if ($title || isset($actions))
        <header class="flex flex-wrap items-center justify-between gap-3 border-b border-line px-4 py-3.5 sm:px-5">
            <div class="min-w-0">
                <h2 class="text-[15px] font-semibold text-ink">{{ $title }}</h2>
                @if ($description)
                    <p class="text-xs text-ink-faint">{{ $description }}</p>
                @endif
            </div>
            @isset($actions)
                <div class="flex items-center gap-2">{{ $actions }}</div>
            @endisset
        </header>
    @endif

    <div @class(['p-4 sm:p-5' => $padded])>
        {{ $slot }}
    </div>
</section>
