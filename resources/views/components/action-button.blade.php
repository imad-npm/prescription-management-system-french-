@props(['type' => 'button', 'id' => null, 'color' => 'primary', 'text' => '', 'href' => '#', 'icon' => null, 'class' => '', 'ml' => '', 'confirm' => null, 'method' => 'DELETE'])
<div {{ $attributes->merge(['class' => 'inline-block']) }}>
    @php
        $confirm = $confirm ?? null;
    @endphp
    @if($type === 'link')
        <a href="{{ $href }}" class="{{ $class ?? '' }} bg-{{ $color }}-600 text-white px-4 py-2 rounded-md hover:bg-{{ $color }}-700 transition {{ $ml ?? '' }}">
            @if($icon ?? false)<i class="{{ $icon }} mr-2"></i>@endif
            {!! $text !!}
        </a>
    @elseif($type === 'button' || $type === 'submit')
        <button type="{{ $type }}" id="{{ $id }}" {{ $attributes->merge(['class' => $class . ' bg-' . $color . '-600 text-white px-4 py-2 rounded-md hover:bg-' . $color . '-700 transition ' . $ml]) }} {{ $confirm ? 'onclick="return confirm(' . Js::from($confirm) . ')"' : '' }}>
            @if($icon ?? false)<i class="{{ $icon }} mr-2"></i>@endif
            {!! $text  !!}
        </button>
    @elseif($type === 'form-button')
        <form action="{{ $href }}" method="POST" class="inline-block {{ $ml ?? '' }}" {{ $confirm ? 'onsubmit="return confirm(' . Js::from($confirm) . ')"' : '' }}>
            @csrf
            @method($method ?? 'DELETE')
            <button type="submit" class="{{ $class ?? '' }} bg-{{ $color }}-600 text-white px-4 py-2 rounded-md hover:bg-{{ $color }}-700 transition">{{ $text }}</button>
        </form>
    @endif
</div>
