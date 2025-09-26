@props([
    'name',
    'value' => null,
    'id' => null,
    'placeholder' => 'Sélectionner une date',
])

<input lang="fr"
    type="date"
    name="{{ $name }}"
    id="{{ $id ?? $name }}"
    value="{{ $value ? \Carbon\Carbon::parse($value)->format('Y-m-d') : '' }}"
    placeholder="{{ $placeholder }}"
    {{ $attributes->merge(['class' => 'mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm']) }}
/>
