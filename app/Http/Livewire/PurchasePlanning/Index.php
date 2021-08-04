<?php

namespace App\Http\Livewire\PurchasePlanning;

use App\Models\PurchasePlanning;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme  = 'bootstrap';

    public $search;

    public function updateSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $purchasePlannings = PurchasePlanning::searchPurchasePlannings($this->search)->orderBy('created_at')->paginate(15);

        return view('livewire.purchase-planning.index', compact('purchasePlannings'));
    }
}
