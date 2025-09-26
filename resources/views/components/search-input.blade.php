@props([
    'name' => 'search',
    'placeholder' => 'Rechercher...',
    'value' => null,
])

<input type="text" name="{{ $name }}" placeholder="{{ $placeholder }}"
       value="{{ $value ?? request($name) }}"
       {{ $attributes->merge(['class' => 'w-full px-2.5 py-1.5 rounded-md border-neutral-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm']) }}>
