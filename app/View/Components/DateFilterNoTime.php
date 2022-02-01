<?php

namespace App\View\Components;

use Illuminate\View\Component;

class DateFilterNoTime extends Component
{
    public $filter;

    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($filter = null)
    {
        $this->filter = $filter;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.date-filter-no-time');
    }
}
