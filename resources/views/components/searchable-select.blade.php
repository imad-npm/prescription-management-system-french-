<div x-data="{
    open: false,
    search: '',
    selected: @js($selected),
    options: @js($options->map(fn($option) => ['value' => $option['value'], 'label' => $option['label']]))->toJson()),
    filteredOptions: [],
    highlightedIndex: -1,

    init() {
        this.filteredOptions = JSON.parse(this.options);
        if (this.selected) {
            const selectedOption = this.filteredOptions.find(option => option.value == this.selected);
            if (selectedOption) {
                this.search = selectedOption.label;
            }
        }
        this.$watch('search', () => this.filterOptions());
        this.$watch('open', (value) => {
            if (value) {
                this.highlightedIndex = -1;
            }
        });
    },

    filterOptions() {
        if (this.search === '') {
            this.filteredOptions = JSON.parse(this.options);
        } else {
            this.filteredOptions = JSON.parse(this.options).filter(option => {
                return option.label.toLowerCase().includes(this.search.toLowerCase());
            });
        }
        this.open = this.filteredOptions.length > 0;
    },

    selectOption(value, label) {
        this.selected = value;
        this.search = label;
        this.open = false;
        this.$dispatch('input', value);
    },

    handleKeydown(event) {
        if (event.key === 'ArrowDown') {
            event.preventDefault();
            this.highlightedIndex = (this.highlightedIndex + 1) % this.filteredOptions.length;
            this.scrollToHighlighted();
        } else if (event.key === 'ArrowUp') {
            event.preventDefault();
            this.highlightedIndex = (this.highlightedIndex - 1 + this.filteredOptions.length) % this.filteredOptions.length;
            this.scrollToHighlighted();
        } else if (event.key === 'Enter') {
            event.preventDefault();
            if (this.highlightedIndex !== -1) {
                const selectedOption = this.filteredOptions[this.highlightedIndex];
                this.selectOption(selectedOption.value, selectedOption.label);
            }
        } else if (event.key === 'Escape') {
            this.open = false;
        }
    },

    scrollToHighlighted() {
        this.$nextTick(() => {
            const highlightedElement = this.$refs.optionsContainer.children[this.highlightedIndex];
            if (highlightedElement) {
                highlightedElement.scrollIntoView({
                    block: 'nearest',
                    inline: 'nearest'
                });
            }
        });
    }
}"
    x-init="init()"
    @click.away="open = false"
    class="relative"
>
    <input
        type="text"
        x-model="search"
        @focus="open = true"
        @keydown="handleKeydown($event)"
        placeholder="{{ $placeholder }}"
        class="form-input block w-full pl-3 pr-10 py-2 text-base leading-6 border-neutral-300 focus:outline-none focus:shadow-outline-blue focus:border-blue-300 sm:text-sm sm:leading-5 rounded-md"
    />

    <input type="hidden" name="{{ $name }}" id="{{ $id }}" x-model="selected">

    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="transform opacity-0 scale-95"
        x-transition:enter-end="transform opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="transform opacity-100 scale-100"
        x-transition:leave-end="transform opacity-0 scale-95"
        class="absolute z-10 mt-1 w-full rounded-md bg-white shadow-lg"
        x-cloak
    >
        <ul x-ref="optionsContainer" class="max-h-60 rounded-md py-1 text-base leading-6 shadow-xs overflow-auto focus:outline-none sm:text-sm sm:leading-5">
            <template x-for="(option, index) in filteredOptions" :key="option.value">
                <li
                    @click="selectOption(option.value, option.label)"
                    :class="{
                        'text-white bg-primary-600': index === highlightedIndex,
                        'text-neutral-900': index !== highlightedIndex,
                        'cursor-pointer select-none relative py-2 pl-3 pr-9': true
                    }"
                    x-text="option.label"
                ></li>
            </template>
            <li x-show="filteredOptions.length === 0" class="text-neutral-900 cursor-default select-none relative py-2 pl-3 pr-9">
                Aucun résultat
            </li>
        </ul>
    </div>
</div>
