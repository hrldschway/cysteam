<?php

namespace App\View\Components;

use Illuminate\View\Component;

class DateFilter extends Component
{
    /**
     * Get the filter date.
     *
     * @var string
     */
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
     * @return \Illuminate\Contracts\View\View|string
     */
    public function render()
    {
        return view('components.date-filter');
    }
}
