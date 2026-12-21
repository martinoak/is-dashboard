{{-- Inclusive Surrogacy wordmark. Size it with a height class, e.g. <x-logo class="h-8" />. --}}
@props(['href' => null])

<a href="{{ $href ?? route('home') }}" wire:navigate class="inline-flex shrink-0 items-center" aria-label="{{ config('app.name') }} home">
    <img src="{{ asset('images/logo.png') }}" alt="{{ config('app.name') }}" {{ $attributes->merge(['class' => 'h-9 w-auto']) }}>
</a>
