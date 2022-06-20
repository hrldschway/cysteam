<?php

namespace App\Http\Livewire\Payslips;

use App\Models\Payroll;
use App\Models\Payslip;
use Livewire\Component;

class Show extends Component
{
    public $payrollId, $payslipId;

    protected function getListeners()
    {
        return [
            'updatePayslipDetails' => '$refresh',
            'refreshPayslip'
        ];
    }

    public function refreshPayslip()
    {
        $refresh;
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

        return view('livewire.payslips.show', compact('payroll', 'payslip'));
    }
}
