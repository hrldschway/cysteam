<?php

namespace App\View\Components\input;

use Illuminate\View\Component;

class select extends Component
{
    public $isRemovable = false;

    public $options = [];

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($isRemovable = true, $options = [])
    {
        $this->isRemovable = $isRemovable;
        $this->options = $options;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|string
     */
    public function render()
    {
        return view('components.input.select');
    }
}
