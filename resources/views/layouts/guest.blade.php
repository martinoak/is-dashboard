<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('layouts.partials.head')
</head>
<body class="min-h-dvh">
    <div class="relative flex min-h-dvh flex-col overflow-hidden">
        <div class="pointer-events-none absolute -top-40 left-1/2 size-[42rem] -translate-x-1/2 rounded-full bg-brand-400/20 blur-3xl dark:bg-brand-600/10" aria-hidden="true"></div>

        <header class="relative flex items-center justify-between px-4 py-4 sm:px-8">
            <x-logo class="h-9 sm:h-11" />
            <x-theme-toggle />
        </header>

        <main class="relative flex flex-1 items-start justify-center px-4 pb-12 pt-4 sm:items-center sm:pt-0">
            {{ $slot }}
        </main>
    </div>

    <x-toast />
</body>
</html>
