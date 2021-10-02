<?php

namespace App\Http\Livewire\Payroll;

use App\Models\Payroll;
use App\Models\Payslip;
use Livewire\Component;
use Livewire\WithPagination;

class Payslips extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => ''],
    ];

    public $payrollId;

    public $search;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount($payrollId)
    {
        $this->payrollId = $payrollId;
    }

    public function render()
    {
        $payroll = Payroll::find($this->payrollId);

        $payslips = $payroll->payslips()->searchPayslips($this->search)->latest()->paginate();

        return view('livewire.payroll.payslips', compact('payroll', 'payslips'));
    }
}
