<?php

namespace App\Http\Livewire\Payroll\Payslip;

use App\Models\Payslip;
use App\Traits\PayslipDeductionTrait;
use Livewire\Component;
use Livewire\WithPagination;

class Deduction extends Component
{
    use WithPagination, PayslipDeductionTrait;

    protected $paginationTheme = 'bootstrap';

    protected $listeners = ['checkDeductions'];

    public $payslipId;
    public $isDeducted = false;

    public function checkDeductions()
    {
        $payslip = $this->getPayslip();

        $this->isDeducted = !$payslip->payslipDeductions->contains('is_deducted', false);
    }

    public function getPayslip()
    {
        return Payslip::find($this->payslipId);
    }

    public function saveDeductions(Payslip $payslip)
    {
        $this->deductPayslip($payslip);

        $this->checkDeductions();

        if (!$payslip->payslipItems()->where('is_approved', false)->count()
            && !$payslip->payslipDeductions()->where('is_deducted', false)->count()) {
            $payslip->is_done = true;
            $payslip->save();
        }
    }

    public function mount($payslipId)
    {
        $this->payslipId = $payslipId;

        $this->checkDeductions();
    }

    public function render()
    {
        $payslip = $this->getPayslip();
        $payslipDeductions = $payslip->payslipDeductions()->paginate();

        return view('livewire.payroll.payslip.deduction', compact('payslip', 'payslipDeductions'));
    }
}
