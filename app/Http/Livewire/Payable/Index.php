<?php

namespace App\Http\Livewire\Payable;

use App\Models\Payable;
use Livewire\WithPagination;
use Livewire\Component;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme  = 'bootstrap';

    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => ''],
    ];

    public $search;

    public $selectedPayable;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }
    public function render()
    {
        $payables = Payable::searchPayables($this->search)->whereHas('partner')
            ->where('balance', '>', 0)
            ->when($this->selectedPayable == 'vendor', function ($query) {
                $query->where('partner_type', '=', 'App\Models\Vendor');
            })
            ->when($this->selectedPayable == 'supplier', function ($query) {
                $query->where('partner_type', '=', 'App\Models\Supplier');
            })
            ->orderByDesc('balance')->paginate();

        return view('livewire.payable.index', compact('payables'));
    }
}
