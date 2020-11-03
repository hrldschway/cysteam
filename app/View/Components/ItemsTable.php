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
     * The additional parameters for detaching related model.
     * 
     * @var array
     */
    public $detachParameters;

    /**
     * Set the header title, route, and route text.
     *
     * @return void
     */
    public function header()
    {
        return array_replace([
            'cardTitle' => isset($this->modelName) ? ucwords(preg_replace('/(?<!\ )[A-Z]/', ' $0', lcfirst($this->modelName))) : class_basename($this->items->first()),
            'routeName' => Str::plural(lcfirst($this->modelName)) . '.create',
            'routeParameters' => [],
            'routeText' => 'New Record',
        ], $this->header);
    }

    /***** CHECKOUT ACTION LINK *****/

    /**
     * The custom checkout route name.
     * 
     * @var string
     */
    public $checkoutRouteName;

    /**
     * The custom checkout route parameters.
     * 
     * @var array
     */
    public $checkoutRouteParameters;

    /**
     * The checkout link parameters generated from the items table column value.
     *
     * @var array
     */
    public $checkoutLinkParameters = [];

    /**
     * The route name for checkout action link.
     * 
     * @return void
     */
    public function checkoutRouteName()
    {
        if (!empty($this->checkoutRouteName)) {
            return $this->checkoutRouteName;
        } else {
            return Str::plural(lcfirst($this->modelName)) . '.checkout';
        }
    }

    public function checkoutParameters()
    {
        if (!empty($this->checkoutRouteParameters)) {
            if (array_key_exists('findColumns', $this->checkoutRouteParameters)) {
                $parameters = [];
                foreach ($this->checkoutRouteParameters['findColumns'] as $parameter) {
                    if (strpos($parameter, ':') !== false) {
                        $parameters[] = strtok($parameter, ':') . '->' . str_replace(':', '', strrchr($parameter, ':'));
                    } else {
                        $parameters[] = $parameter;
                    }
                }

                return $parameters;
            }
        } elseif (!empty($this->actionLinkParameters)) {
            return $this->actionLinkParameters;
        } else {
            return $this->checkoutRouteParameters;
        }
    }

    /***** SHOW ACTION LINK *****/

    /**
     * The custom show route name.
     * 
     * @var string
     */
    public $showRouteName;

    /**
     * The custom show route parameters.
     * 
     * @var array
     */
    public $showRouteParameters;

    /**
     * The show link parameters generated from the items table column value.
     *
     * @var array
     */
    public $showLinkParameters = [];

    /**
     * The route name for show action link.
     * 
     * @return void
     */
    public function showRouteName()
    {
        if (!empty($this->showRouteName)) {
            return $this->showRouteName;
        } else {
            return Str::plural(lcfirst($this->modelName)) . '.show';
        }
    }

    public function showParameters()
    {
        if (!empty($this->showRouteParameters)) {
            if (array_key_exists('findColumns', $this->showRouteParameters)) {
                $parameters = [];
                foreach ($this->showRouteParameters['findColumns'] as $parameter) {
                    if (strpos($parameter, ':') !== false) {
                        $parameters[] = strtok($parameter, ':') . '->' . str_replace(':', '', strrchr($parameter, ':'));
                    } else {
                        $parameters[] = $parameter;
                    }
                }

                return $parameters;
            }
        } elseif (!empty($this->actionLinkParameters)) {
            return $this->actionLinkParameters;
        } else {
            return $this->showRouteParameters;
        }
    }

    /****** EDIT ROUTE INFO ******/

    /**
     * The custom edit route name.
     * 
     * @var string
     */
    public $editRouteName;

    /**
     * The custom show route parameters.
     * 
     * @var array
     */
    public $editRouteParameters;

    /**
     * The show link parameters generated from the items table column value.
     *
     * @var array
     */
    public $editLinkParameters = [];

    /**
     * The edit action route name.
     *
     * @return void
     */
    public function editRouteName()
    {
        if (!empty($this->editRouteName)) {
            return $this->editRouteName;
        } else {
            return Str::plural(lcfirst($this->modelName)) . '.edit';
        }
    }

    /**
     * Generate the parameters for edit route.
     *
     * @return void
     */
    public function editParameters()
    {
        if (!empty($this->editRouteParameters)) {
            if (array_key_exists('findColumns', $this->editRouteParameters)) {
                $parameters = [];
                foreach ($this->editRouteParameters['findColumns'] as $parameter) {
                    if (strpos($parameter, ':') !== false) {
                        $parameters[] = strtok($parameter, ':') . '->' . str_replace(':', '', strrchr($parameter, ':'));
                    } else {
                        $parameters[] = $parameter;
                    }
                }

                return $parameters;
            }
        } elseif (!empty($this->actionLinkParameters)) {
            return $this->actionLinkParameters;
        } else {
            return $this->editRouteParameters;
        }
    }

    /****** DESTROY ROUTE INFO ******/

    /**
     * The custom destroy route name.
     * 
     * @var string
     */
    public $destroyRouteName;

    /**
     * The custom destroy route parameters.
     * 
     * @var array
     */
    public $destroyRouteParameters;

    /**
     * The destroy link parameters generated from the items table column value.
     *
     * @var array
     */
    public $destroyLinkParameters = [];

    /**
     * The edit action route name.
     *
     * @return void
     */
    public function destroyRouteName()
    {
        if (!empty($this->destroyRouteName)) {
            return $this->destroyRouteName;
        } elseif (strpos($this->header()['routeText'], 'Attach') !== false) {
            return strtok(request()->route()->getName(), '.') . '.detach' . $this->modelName;
        } else {
            return Str::plural(lcfirst($this->modelName)) . '.destroy';
        }
    }

    /**
     * Generate the parameters for destroy route.
     *
     * @return void
     */
    public function destroyParameters()
    {
        if (!empty($this->destroyRouteParameters)) {
            if (array_key_exists('findColumns', $this->destroyRouteParameters)) {
                $parameters = [];
                foreach ($this->destroyRouteParameters['findColumns'] as $parameter) {
                    if (strpos($parameter, ':') !== false) {
                        $parameters[] = strtok($parameter, ':') . '->' . str_replace(':', '', strrchr($parameter, ':'));
                    } else {
                        $parameters[] = $parameter;
                    }
                }

                return $parameters;
            }
        } elseif (strpos($this->header()['routeText'], 'Attach') !== false && !empty($this->detachParameters)) {
            return $this->detachParameters;
        } elseif (!empty($this->actionLinkParameters)) {
            return $this->actionLinkParameters;
        } else {
            return $this->destroyRouteParameters;
        }
    }

    /**
     * The appended request for form.
     *
     * @var array
     */
    public $appendedRequests;

    /**
     * Check if card toolbar is to be hide or not.
     * 
     * @var bool
     */
    public $hideCardToolbar;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct(
        $items,
        $modelName = '',
        $header = [],
        $checkoutRouteName = '',
        $checkoutRouteParameters = [],
        $showRouteName = '',
        $showRouteParameters = [],
        $editRouteName = '',
        $editRouteParameters = [],
        $destroyRouteName = '',
        $destroyRouteParameters = [],
        $actionLinks = [],
        $actionLinkParameters = [],
        $detachParameters = [],
        $columns = [],
        $listMode = 'multiple',
        $appendedRequests = [],
        $hideCardToolbar = false
    ) {
        $this->items = $items;
        $this->actionLinks = count($actionLinks) ? $actionLinks : $this->actionLinks;
        $this->actionLinkParameters = $actionLinkParameters;
        $this->detachParameters = $detachParameters;
        $this->header = $header;
        $this->columns = count($columns) ? $columns : array_keys($this->items->first()->getAttributes());
        $this->checkoutRouteName = $checkoutRouteName;
        $this->checkoutRouteParameters = $checkoutRouteParameters;
        $this->showRouteName = $showRouteName;
        $this->showRouteParameters = $showRouteParameters;
        $this->editRouteName = $editRouteName;
        $this->editRouteParameters = $editRouteParameters;
        $this->destroyRouteName = $destroyRouteName;
        $this->destroyRouteParameters = $destroyRouteParameters;
        $this->listMode = $listMode;
        $this->modelName = !empty($modelName) ? $modelName : ucfirst(Str::singular(strtok(request()->route()->getName(), '.')));
        $this->appendedRequests = $appendedRequests;
        $this->hideCardToolbar = $hideCardToolbar;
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
