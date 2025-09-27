<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\Support\Collection;

class SearchableSelect extends Component
{
    public string $name;
    public string $id;
    public string $placeholder;
    public Collection $options;
    public $selected;

    /**
     * Create a new component instance.
     *
     * @param string $name The name attribute for the hidden input.
     * @param string $id The id attribute for the component.
     * @param string $placeholder The placeholder text for the search input.
     * @param array $options An array of associative arrays, each with 'value' and 'label'.
     * @param mixed $selected The currently selected value.
     * @return void
     */
    public function __construct(string $name, string $id, string $placeholder = 'Select an option', array $options = [], $selected = null)
    {
        $this->name = $name;
        $this->id = $id;
        $this->placeholder = $placeholder;
        $this->options = collect($options);
        $this->selected = $selected;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.searchable-select');
    }
}
