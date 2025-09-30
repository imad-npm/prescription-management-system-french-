@props([
    'options' => [],
    'name',
    'placeholder' => 'Select an option',
    'value' => null,
])

<div 
    x-data="customSelect({
        options: {{ json_encode(array_map(function($key, $value) { return ['id' => $key, 'text' => $value]; }, array_keys($options), array_values($options))) }},
        selected: '{{ old($name, $value) }}',
        placeholder: '{{ $placeholder }}',
        name: '{{ $name }}'
    })"
    x-init="init()"
    class="relative"
>
    
    <input type="hidden" name="{{ $name }}" x-model="selectedValue">

    <div class="relative mt-1" @click.away="open = false">
        <input 
            type="text"
            x-model="searchTerm"
            @focus="open = true"
            x-bind:placeholder="selectedText"
            class="w-full py-2 pl-3 pr-10 text-left bg-white rounded-md shadow-sm cursor-default focus:outline-none focus:ring-1 focus:ring-primary-500 focus:border-primary-500 sm:text-sm border border-neutral-300 placeholder-neutral-800"
        >
        <div class="absolute inset-y-0 right-0 flex items-center pr-2">
            <button x-show="selectedValue" @click="clearSelection()" type="button" class="cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-gray-400 hover:text-gray-500">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
            <span class="pointer-events-none">
                <svg class="w-5 h-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M10 3a.75.75 0 01.53.22l3.5 3.5a.75.75 0 01-1.06 1.06L10 4.81 7.03 7.78a.75.75 0 01-1.06-1.06l3.5-3.5A.75.75 0 0110 3zm-3.78 9.28a.75.75 0 011.06 0L10 15.19l2.97-2.97a.75.75 0 111.06 1.06l-3.5 3.5a.75.75 0 01-1.06 0l-3.5-3.5a.75.75 0 010-1.06z" clip-rule="evenodd" />
                </svg>
            </span>
        </div>
    </div>

    <div 
        x-show="open"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="absolute z-10 w-full mt-1 bg-white rounded-md shadow-lg max-h-60 ring-1 ring-black ring-opacity-5 overflow-auto focus:outline-none sm:text-sm"
        style="display: none;"
    >
        <ul class="py-1">
            <template x-for="option in filteredOptions" :key="option.id">
                <li 
                    @click="selectOption(option)"
                    class="px-3 py-2 text-neutral-700 cursor-pointer hover:bg-primary-500 hover:text-white"
                    :class="{ 'bg-primary-100': selectedValue == option.id }"
                >
                    <span x-text="option.text"></span>
                </li>
            </template>
            <template x-if="filteredOptions.length === 0">
                <li class="px-3 py-2 text-neutral-500 italic">No options found matching your search.</li>
            </template>
        </ul>
    </div>
</div>

@pushOnce('scripts')
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('customSelect', (config) => ({
            open: false,
            searchTerm: '',
            selectedText: config.placeholder,
            selectedValue: config.selected,
            options: config.options,
            filteredOptions: [],

            init() {
                console.log('Initial selected value:', config.selected);
                this.filteredOptions = this.options;
                if (this.selectedValue) {
                    const selectedOption = this.options.find(opt => opt.id == this.selectedValue);
                    if (selectedOption) {
                        this.selectedText = selectedOption.text;
                    }
                } else {
                    this.selectedText = config.placeholder;
                }
                this.$watch('searchTerm', () => {
                    this.filterOptions();
                });
                this.$watch('selectedValue', () => {
                    if (this.selectedValue) {
                        const selectedOption = this.options.find(opt => opt.id == this.selectedValue);
                        if (selectedOption) {
                            this.selectedText = selectedOption.text;
                        }
                    } else {
                        this.selectedText = config.placeholder;
                    }
                });
            },

            filterOptions() {
                if (!this.searchTerm) {
                    this.filteredOptions = this.options;
                    return;
                }
                this.filteredOptions = this.options.filter(option => {
                    return option.text.toLowerCase().includes(this.searchTerm.toLowerCase());
                });
            },

            selectOption(option) {
                this.selectedValue = option.id;
                this.open = false;
                this.searchTerm = '';
            },

            clearSelection() {
                this.selectedValue = null;
                this.searchTerm = '';
            }
        }));
    });
</script>
@endPushOnce