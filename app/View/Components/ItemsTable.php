<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\Support\Str;

class ItemsTable extends Component
{

    /**
     * Get the collection of model.
     *
     * @var App\Models\{Model};
     */
    public $items;

    /**
     * The model name of the collection.
     *
     * @var string
     */
    public $modelName;

    /**
     * Set the header title, route, and route text.
     *
     * @return void
     */
    public function header() {
        return array_replace([
            'cardTitle' => class_basename($this->items->first()),
            'routeName' => Str::plural(strtolower(preg_replace('/\B([A-Z])/', '_$1', $this->modelName))) . '.create',
            'routeParameters' => [],
            'routeText' => 'New Record',
        ], $this->header);
    }

    /**
     * Set the default action links.
     *
     * @var array
     */
    public $actionLinks = [
        'edit',
        'show',
        'destroy'
    ];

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

    /**
     * The related model columns to be populated to table list.
     *
     * @var array
     */
    public $relatedModelColumns;

    /**
     * Convert relationships to singular form.
     *
     * @return void
     */
    function relationships($relatedModels) {
        $relationships = [];

        foreach($relatedModels as $relatedModel) {
            $relationships[] = Str::singular($relatedModel);
        }

        return $relationships;
    }

    /**
     * Set the column names to be displayed in the table header.
     *
     * @return void
     */
    public function columnNames()
    {
        if(count($this->onlyColumns)) {
            return $this->onlyColumns;
        } else {
            return array_merge($this->relationships($this->relatedModels), array_diff(array_keys($this->items->first()->getAttributes()), $this->except()));
        }
    }

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($items, $modelName = '', $header = [], $actionLinks = [], $onlyColumns = [], $exceptColumns = [], $relatedModels = [], $relatedModelColumns = [])
    {
        $this->items = $items;
        $this->actionLinks = count($actionLinks) ? $actionLinks : $this->actionLinks;
        $this->header = $header;
        $this->exceptColumns = $exceptColumns;
        $this->relatedModels = $relatedModels;
        $this->onlyColumns = $onlyColumns;
        $this->modelName = !empty($modelName) ? $modelName : Str::singular(strtok(request()->route()->getName(), '.'));
        $this->relatedModelColumns = $relatedModelColumns;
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
