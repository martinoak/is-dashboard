<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('layouts.partials.head')
</head>
<body class="min-h-dvh">
    @php
        $user = auth()->user();
        $navigation = \App\Support\Navigation::for($user);
    @endphp

    <div x-data="{ sidebarOpen: false }" x-on:livewire:navigating.window="sidebarOpen = false" class="min-h-dvh lg:pl-64">
        {{-- Mobile backdrop --}}
        <div x-show="sidebarOpen" x-transition.opacity x-cloak x-on:click="sidebarOpen = false" class="fixed inset-0 z-40 bg-zinc-950/40 backdrop-blur-[2px] lg:hidden"></div>

        {{-- Sidebar: off-canvas drawer on mobile, fixed column from lg: up --}}
        <aside
            x-bind:class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col border-r border-line bg-surface transition-transform duration-200 lg:w-64 lg:translate-x-0"
        >
            <div class="flex h-16 items-center justify-between px-5">
                <x-logo />
                <button type="button" x-on:click="sidebarOpen = false" class="rounded-lg p-1.5 text-ink-faint hover:bg-muted lg:hidden" aria-label="Close menu">
                    <x-icon name="x" />
                </button>
            </div>

            <nav class="flex-1 space-y-6 overflow-y-auto px-3 py-4">
                @foreach ($navigation as $section)
                    <div>
                        @if ($section['heading'])
                            <p class="mb-1.5 px-3 text-[11px] font-semibold uppercase tracking-wider text-ink-faint">{{ $section['heading'] }}</p>
                        @endif
                        <ul class="space-y-0.5">
                            @foreach ($section['items'] as $item)
                                @php($isActive = request()->routeIs($item['active']))
                                <li>
                                    <a
                                        href="{{ route($item['route']) }}"
                                        wire:navigate
                                        @class([
                                            'group flex items-center gap-3 rounded-xl px-3 py-2 text-sm font-medium transition',
                                            'bg-brand-50 text-brand-700 dark:bg-brand-500/10 dark:text-brand-300' => $isActive,
                                            'text-ink-soft hover:bg-muted hover:text-ink' => ! $isActive,
                                        ])
                                        @if ($isActive) aria-current="page" @endif
                                    >
                                        <x-icon :name="$item['icon']" @class(['text-brand-600 dark:text-brand-400' => $isActive, 'text-ink-faint group-hover:text-ink-soft' => ! $isActive]) />
                                        <span class="flex-1">{{ $item['label'] }}</span>
                                        @if (($item['badge'] ?? 0) > 0)
                                            <span class="rounded-full bg-brand-600 px-1.5 py-px text-[11px] font-semibold tabular-nums text-white">{{ $item['badge'] }}</span>
                                        @endif
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </nav>

            <div class="space-y-3 border-t border-line p-4">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-ink-faint">Appearance</span>
                    <x-theme-toggle />
                </div>
                <div class="flex items-center gap-3">
                    <x-avatar :initials="$user->initials()" />
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-medium text-ink">{{ $user->name }}</p>
                        <p class="truncate text-xs text-ink-faint">{{ $user->role->label() }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-lg p-2 text-ink-faint hover:bg-muted hover:text-ink" title="Sign out" aria-label="Sign out">
                            <x-icon name="logout" />
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        {{-- Mobile top bar --}}
        <header class="sticky top-0 z-30 flex h-14 items-center justify-between border-b border-line bg-surface/85 px-4 backdrop-blur lg:hidden">
            <button type="button" x-on:click="sidebarOpen = true" class="-ml-1.5 rounded-lg p-1.5 text-ink-soft hover:bg-muted" aria-label="Open menu">
                <x-icon name="menu" class="size-6" />
            </button>
            <x-logo class="h-7" />
            <x-avatar :initials="$user->initials()" size="sm" />
        </header>

        <main class="mx-auto w-full max-w-7xl px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
            {{ $slot }}
        </main>
    </div>

    <x-toast />
</body>
</html>
