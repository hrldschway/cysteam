<?php

namespace App\Http\Livewire\Payroll;

use App\Models\Payroll;
use App\Models\Payslip;
use Livewire\Component;
use Livewire\WithPagination;

class DateTimeRecord extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $queryString = [
        'page' => ['except' => 1],
        'search' => ['except' => ''],
    ];

    public $payrollId;

    public $payslipId;
    
    public $search;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount($payrollId, $payslipId)
    {
        $this->payrollId = $payrollId;

        $this->payslipId = $payslipId;
    }

    public function render()
    {
        $payroll = Payroll::find($this->payrollId);

        $payslip = Payslip::find($this->payslipId);

        $dateTimeRecords = $payslip->dateTimeRecords()->orderByDesc('start_at')->paginate();
        
        return view('livewire.payroll.date-time-record', compact('payroll', 'payslip', 'dateTimeRecords'));
    }
}
