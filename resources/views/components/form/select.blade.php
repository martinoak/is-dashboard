@props(['label' => null, 'options' => [], 'placeholder' => null])

@php($field = $attributes->wire('model')->value() ?: $attributes->get('name'))

<label class="block">
    @if ($label)
        <span class="mb-1.5 block text-sm font-medium text-ink">{{ $label }}</span>
    @endif
    <select {{ $attributes->merge(['class' => 'block h-10 w-full rounded-xl border border-line bg-surface px-3 text-sm text-ink shadow-xs focus:border-brand-500 focus:ring-3 focus:ring-brand-500/15 focus:outline-none'])->class(['border-red-500!' => $errors->has($field)]) }}>
        @if ($placeholder !== null)
            <option value="">{{ $placeholder }}</option>
        @endif
        @foreach ($options as $value => $optionLabel)
            <option value="{{ $value }}">{{ $optionLabel }}</option>
        @endforeach
    </select>
    @error($field)
        <span class="mt-1 block text-xs text-red-600 dark:text-red-400">{{ $message }}</span>
    @enderror
</label>
