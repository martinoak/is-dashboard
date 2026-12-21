{{-- Journey stepper. $steps: list of enum cases with label(); $current: the current case. --}}
@props(['steps', 'current'])

@php($currentIndex = array_search($current, $steps, true))

<ol class="grid gap-3 sm:grid-flow-col sm:auto-cols-fr sm:gap-0">
    @foreach ($steps as $index => $step)
        @php($state = $currentIndex === false ? 'upcoming' : ($index < $currentIndex ? 'done' : ($index === $currentIndex ? 'current' : 'upcoming')))
        <li class="relative flex items-center gap-3 sm:flex-col sm:gap-2 sm:text-center">
            @unless ($loop->last)
                <span @class([
                    'absolute left-[15px] top-8 h-[calc(100%-8px)] w-0.5 sm:left-1/2 sm:top-[15px] sm:h-0.5 sm:w-full',
                    'bg-brand-500' => $state === 'done',
                    'bg-line' => $state !== 'done',
                ]) aria-hidden="true"></span>
            @endunless
            <span @class([
                'relative z-10 grid size-8 shrink-0 place-items-center rounded-full text-xs font-semibold ring-4 ring-surface',
                'bg-brand-600 text-white' => $state === 'done',
                'bg-brand-600 text-white ring-brand-100! dark:ring-brand-500/25!' => $state === 'current',
                'bg-muted text-ink-faint' => $state === 'upcoming',
            ])>
                @if ($state === 'done')
                    <x-icon name="check" class="size-4" />
                @else
                    {{ $index + 1 }}
                @endif
            </span>
            <span @class(['text-sm', 'font-semibold text-ink' => $state === 'current', 'text-ink-soft' => $state !== 'current'])>{{ $step->label() }}</span>
        </li>
    @endforeach
</ol>
