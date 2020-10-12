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
     * The columns to be displayed in the table.
     *
     * @var array
     */
    public $columns;

    /**
     * The list mode of the table.
     *
     * @var string
     */
    public $listMode;

    /**
     * Set the header title, route, and route text.
     *
     * @return void
     */
    public function header() {
        return array_replace([
            'cardTitle' => isset($this->modelName) ? ucwords(preg_replace('/(?<!\ )[A-Z]/', ' $0', lcfirst($this->modelName))) : class_basename($this->items->first()),
            'routeName' => Str::plural(lcfirst($this->modelName)) . '.create',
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
     * The custom parameters for action links.
     *
     * @var array
     */
    public $actionLinkParameters;

    /**
     * The show action links custom route.
     *
     * @var array
     */
    public $showLink;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($items, $modelName = '', $header = [], $showLink = [], $actionLinks = [], $actionLinkParameters = [], $columns = [], $listMode = 'multiple')
    {
        $this->items = $items;
        $this->actionLinks = count($actionLinks) ? $actionLinks : $this->actionLinks;
        $this->actionLinkParameters = $actionLinkParameters;
        $this->header = $header;
        $this->columns = $columns;
        $this->showLink = $showLink;
        $this->listMode = $listMode;
        $this->modelName = !empty($modelName) ? $modelName : Str::singular(strtok(request()->route()->getName(), '.'));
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
