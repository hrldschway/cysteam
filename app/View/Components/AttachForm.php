<?php

namespace App\View\Components;

use Illuminate\View\Component;

class AttachForm extends Component
{
    /**
     * The items to be iterated to select input field.
     *
     * @var object
     */
    public $items;

    /**
     * The attach number of model.
     *
     * @var string
     */
    public $attachNumber = 'single';

    /**
     * The parent model of the model to be attached.
     *
     * @var object
     */
    public $parentModel;

    /**
     * The model name to be attached.
     *
     * @var object
     */
    public $modelName;

    /**
     * The route name to pass the form.
     *
     * @var string
     */
    public $routeName;

    /**
     * The route parameters.
     *
     * @var array
     */
    public $routeParameters = [];

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($items, $parentModel, $modelName, $routeName, $routeParameters, $attachNumber = 'single')
    {
        $this->items = $items;
        $this->parentModel = $parentModel;
        $this->modelName = $modelName;
        $this->routeName = $routeName;
        $this->routeParameters = $routeParameters;
        $this->attachNumber = $attachNumber;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\View\View|string
     */
    public function render()
    {
        return view('components.attach-form');
    }
}
