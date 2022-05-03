<?php

namespace App\Http\Livewire\Payroll\Payslip;

use App\Models\EmployeeLoan;
use App\Models\Payslip;
use App\Models\PayslipEmployeeLoan;
use Livewire\Component;
use Livewire\WithPagination;

class Loan extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $payslipId;

    public $employee_loan_id, $amount;
    public $isLoanModal = false;
    public $isButtonEnabled = true;

    protected $rules = [
        'employee_loan_id' => ['required', 'exists:employee_loans,id']
    ];

    protected $validationAttributes = [
        'employee_loan_id' => 'loan'
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function openAddLoanModal()
    {
        $this->reset('isButtonEnabled');

        $this->isLoanModal = true;
    }

    public function closeLoanModal()
    {
        $this->isLoanModal = false;

        $this->dispatchBrowserEvent('reset-selected-loan');
    }

    public function addLoanToPayslip()
    {
        $this->validate();

        if (!$this->isButtonEnabled) {
            return;
        }

        $this->isButtonEnabled = false;

        $employeeLoan = EmployeeLoan::find($this->validate()['employee_loan_id']);

        $payslipEmployeeLoan = new PayslipEmployeeLoan($this->validate());
        $payslipEmployeeLoan->payslip_id = $this->payslipId;
        $payslipEmployeeLoan->amount = $employeeLoan->contribution_amount;
        $payslipEmployeeLoan->save();

        $payslip = Payslip::find($this->payslipId);

        $this->emit('savePayslip', $payslip->id);
        $this->emit('updatePayslipDetails');

        $this->closeLoanModal();
    }

    public function deleteLoan(PayslipEmployeeLoan $payslipEmployeeLoan)
    {
        $this->dispatchBrowserEvent('swal:confirmDeleteLoan', ['payslipLoanId' => $payslipEmployeeLoan->id]);
    }

    public function confirmDeleteLoan(PayslipEmployeeLoan $payslipEmployeeLoan)
    {
        $payslip = $payslipEmployeeLoan->payslip;

        $payslip->amount += $payslipEmployeeLoan->amount;
        $payslip->total_deductions -= $payslipEmployeeLoan->amount;
        $payslip->save();
        
        $payslipEmployeeLoan->delete();

        $this->emit('savePayslip', $payslip->id);
        $this->emit('updatePayslipDetails');
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function mount($payslipId)
    {
        $this->payslipId = $payslipId;
    }

    public function render()
    {
        $payslip = Payslip::find($this->payslipId);
        
        $payslipEmployeeLoans = $payslip->payslipEmployeeLoans()->paginate();

        return view('livewire.payroll.payslip.loan', compact('payslip', 'payslipEmployeeLoans'));
    }
}
