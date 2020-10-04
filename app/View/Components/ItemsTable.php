<?php

namespace App\View\Components;

use Illuminate\View\Component;

class ItemsTable extends Component
{

    /**
     * Get the collection of model.
     *
     * @var App\Models\{Model};
     */
    public $items;

    /**
     * Set the default columns to not be displayed.
     * 
     * @var array
     */
    public $defaultExceptColumns = [
        'id',
        'created_at',
        'updated_at'
    ];

    /**
     * Set the additional columns to not be displayed.
     * 
     * @var array
     */
    public $exceptColumns = [];

    /**
     * Merge the default columns and the additional columns to not be displayed.
     * 
     * @var array
     */
    public function except() {
        return array_merge($this->exceptColumns, $this->defaultExceptColumns);
    }

    /**
     * Set the related models
     * 
     * @var array
     */
    public $relatedModels = [];

    public function columnNames() {
        return array_merge($this->relatedModels, array_diff(array_keys($this->items->first()->getAttributes()), $this->except()));
    }

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($items, $exceptColumns = [], $relatedModels = [])
    {
        $this->items = $items;
        $this->exceptColumns = $exceptColumns;
        $this->relatedModels = $relatedModels;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\View\View|string
     */
    public function render()
    {
        return view('components.items-table');
    }
}
