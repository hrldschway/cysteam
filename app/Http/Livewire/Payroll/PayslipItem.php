<?php

namespace App\Http\Livewire\Payroll;

use App\Models\Payslip;
use Livewire\Component;

class PayslipItem extends Component
{
    public $payslipId;

    public function mount($payslipId)
    {
        $this->payslipId = $payslipId;
    }

    public function render()
    {
        $payslip = Payslip::find($this->payslipId);
        $payslipItems = $payslip->payslipItems()->paginate(30);
        
        return view('livewire.payroll.payslip-item', compact('payslip', 'payslipItems'));
    }
}
