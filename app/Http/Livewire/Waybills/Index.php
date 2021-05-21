<?php

namespace App\Http\Livewire\Waybills;

use App\Models\Waybill;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $searchQuery;

    public function updateSearchQuery()
    {
        $this->resetPage();
    }

    public function render()
    {
        $waybills = Waybill::searchWaybills($this->searchQuery)->paginate();

        return view('livewire.waybills.index', compact('waybills'));
    }
}
