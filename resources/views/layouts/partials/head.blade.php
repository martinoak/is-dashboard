<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="theme-color" content="#ffffff" media="(prefers-color-scheme: light)">
<meta name="theme-color" content="#0c0c10" media="(prefers-color-scheme: dark)">
<link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
<link rel="icon" type="image/png" href="{{ asset('images/icon-192.png') }}" sizes="192x192">
<link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
<title>{{ isset($title) ? $title.' · ' : '' }}{{ config('app.name') }}</title>

{{-- Apply the stored theme before first paint to avoid a light flash in dark mode. --}}
<script>
    (() => {
        let theme = 'system';
        try { theme = localStorage.getItem('theme') ?? 'system'; } catch {}
        const dark = theme === 'dark' || (theme === 'system' && matchMedia('(prefers-color-scheme: dark)').matches);
        document.documentElement.classList.toggle('dark', dark);
    })();
</script>

@fonts
@vite(['resources/css/app.css', 'resources/js/app.js'])
