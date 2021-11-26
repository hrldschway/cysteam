<?php

namespace App\Http\Livewire\Reports;

use Livewire\Component;

class BadOrder extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public function render()
    {
        return view('livewire.reports.bad-order');
    }
}
