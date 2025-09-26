@props([
    'action',
    'placeholder' => 'Rechercher...',
])

<div class="mb-4">
    <form action="{{ $action }}" method="GET" class="flex items-center space-x-2">
        <div class="flex-grow">
            <x-search-input :placeholder="$placeholder" />
        </div>
        <button type="submit" class="bg-primary-600 text-white px-4 py-2 rounded-md hover:bg-primary-700 transition">Rechercher</button>
        @if(request('search'))
            <a href="{{ $action }}" class="text-neutral-500 hover:text-neutral-700">Effacer</a>
        @endif
    </form>
</div>
