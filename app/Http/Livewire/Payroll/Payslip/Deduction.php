<?php

namespace App\Http\Livewire\Payroll\Payslip;

use App\Models\Payslip;
use Livewire\Component;
use Livewire\WithPagination;

class Deduction extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    protected $listeners = ['checkDeductions'];

    public $payslipId;
    public $isDeducted = false;

    public function checkDeductions()
    {
        $payslip = $this->getPayslip();

        $salary = $payslip->payslipItems->sum('amount');
        $deductions = $payslip->payslipDeductions->sum('amount');

        $deductedAmount = $salary - $deductions;

        $this->isDeducted = ($payslip->amount == $deductedAmount);
    }

    public function getPayslip()
    {
        return Payslip::find($this->payslipId);
    }

    public function saveDeductions(Payslip $payslip)
    {
        $deductions = $payslip->payslipDeductions->sum('amount');
        $salary = $payslip->payslipItems->sum('amount');

        $payslip->amount = $salary - $deductions;
        $payslip->save();

        $this->checkDeductions();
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
