@props([
    'name', 
    'label' => '', 
    'type' => 'text', 
    'value' => null, 
    'required' => false, 
    'options' => [],
    'searchable' => false,
    'placeholder' => 'Rechercher',
])

<div class="{{ $attributes->get('class') }}">
    <label for="{{ $name }}" class="block text-sm font-medium text-neutral-700">{{ $label }}</label>

    @php
        $value = $value ?? '';
        $required = $required ?? false;
    @endphp

    @if($type === 'textarea')
        <textarea name="{{ $name }}" id="{{ $name }}" rows="{{ $rows ?? 3 }}" 
            class="mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm {{ $errors->has($name) ? 'border-red-500' : '' }}" 
            {{ $required ? 'required' : '' }}
        >{{ old($name, $value) }}</textarea>

    @elseif($type === 'select')
        @if($searchable)
            <x-custom-select
                :name="$name"
                :options="$options"
                :value="old($name, $value)"
                :placeholder="$placeholder"
            />
        @else
            <select 
                name="{{ $name }}" 
                id="{{ $name }}" 
                {{ $attributes->merge(['class' => 'mt-1 block w-full rounded-md border-neutral-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm ' . ($errors->has($name) ? 'border-red-500' : '')]) }}
                {{ $required ? 'required' : '' }}
            >
                @if($placeholder)
                    <option value="">{{ $placeholder }}</option>
                @endif
                @foreach($options as $optionValue => $optionLabel)
                    <option value="{{ $optionValue }}" {{ (old($name, $value) == $optionValue) ? 'selected' : '' }}>{{ $optionLabel }}</option>
                @endforeach
                {{ $slot }}
            </select>
        @endif

    @elseif($type === 'date')
        <x-date-picker name="{{ $name }}" id="{{ $name }}" value="{{ old($name, $value) }}" :attributes="$attributes->merge(['class' => $errors->has($name) ? 'border-red-500' : ''])" />

    @else
        <input type="{{ $type }}" name="{{ $name }}" id="{{ $name }}" value="{{ old($name, $value) }}"
            {{ $attributes->merge(['class' => 'mt-1 py-1 px-2 block w-full rounded-md border-neutral-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 sm:text-sm ' . ($errors->has($name) ? 'border-red-500' : '')]) }}
            {{ $required ? 'required' : '' }}
        >
    @endif

    @if($help ?? false)
        <p class="mt-2 text-sm text-neutral-500">{{ $help }}</p>
    @endif

    @error($name)
        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
