<?php

namespace App\Http\Livewire\Collection;

use App\Models\Collection;
use App\Models\Customer;
use Livewire\Component;
use Livewire\WithPagination;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx\Theme;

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
        $customers = Customer::searchCustomers($this->search)
                ->whereHas('collections')->paginate(15);

        return view('livewire.collection.index', compact('customers'));
    }
}
