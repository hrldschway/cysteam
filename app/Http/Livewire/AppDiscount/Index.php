<?php

namespace App\Http\Livewire\AppDiscount;

use App\Models\AppDiscount;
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
        $appDiscounts = AppDiscount::searchAppDiscounts($this->search)->orderBy('name')->paginate(15);

        return view('livewire.app-discount.index', compact('appDiscounts'));
    }
}
