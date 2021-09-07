<?php

namespace App\Http\Livewire\Payroll;

use App\Models\Payroll;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $payrolls = Payroll::searchPayrolls($this->search)->latest()->paginate();

        return view('livewire.payroll.index', compact('payrolls'));
    }
}
