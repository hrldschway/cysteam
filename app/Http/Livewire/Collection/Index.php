<?php

namespace App\Http\Livewire\Collection;

use App\Models\Collection;
use App\Models\Customer;
use Livewire\Component;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx\Theme;

class Index extends Component
{
    protected $paginationTheme  = 'bootstrap';

    public $search;

    public function render()
    {
        $customers = Customer::searchCustomers($this->search)
                ->whereHas('collections')->paginate(15);

        return view('livewire.collection.index', compact('customers'));
    }
}
