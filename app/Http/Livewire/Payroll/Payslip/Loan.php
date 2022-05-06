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

    public $employee_loan_id, $amount, $loanBalance, $payslipEmployeeLoanId, $selectedEmployeeLoanText, $payslipEmployeeLoanAmount;
    public $isLoanModal = false;
    public $isButtonEnabled = true;

    protected function rules()
    {
        return [
            'employee_loan_id' => ['required', 'exists:employee_loans,id'],
            'amount' => ['required', 'numeric', 'gt:0', 'lte:' . $this->loanBalance]
        ];
    }

    protected $messages = [
        'amount.lte' => 'The entered amount exceeded the remaining amount to be paid for loan.'
    ];

    protected $validationAttributes = [
        'employee_loan_id' => 'loan'
    ];

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function updatedEmployeeLoanId()
    {
        $employeeLoan = EmployeeLoan::find($this->employee_loan_id);
        $this->amount = $employeeLoan->contribution_amount;
        
        if ($this->payslipEmployeeLoanAmount) $this->amount = $this->payslipEmployeeLoanAmount;

        $this->loanBalance = $employeeLoan->balance;
    }

    protected function resetForm()
    {
        $this->reset([
            'employee_loan_id',
            'amount',
            'loanBalance',
            'payslipEmployeeLoanId',
            'selectedEmployeeLoanText',
            'payslipEmployeeLoanAmount',
            'isButtonEnabled'
        ]);
    }

    public function openAddLoanModal()
    {
        $this->resetForm();
        $this->dispatchBrowserEvent('load-employee-loan-select');
        $this->isLoanModal = true;
    }

    public function openEditEditModal(PayslipEmployeeLoan $payslipEmployeeLoan)
    {
        $this->resetForm();

        $this->payslipEmployeeLoanId = $payslipEmployeeLoan->id;
        $this->selectedEmployeeLoanText = $payslipEmployeeLoan->employeeLoan->title . ' (Amount: ' . $payslipEmployeeLoan->employeeLoan->loan_amount . ')';
        $this->payslipEmployeeLoanAmount = $payslipEmployeeLoan->amount;

        $this->employee_loan_id = $payslipEmployeeLoan->employeeLoan->id;
        $this->amount = $payslipEmployeeLoan->amount;
        $this->loanBalance = $payslipEmployeeLoan->employeeLoan->balance;

        $this->dispatchBrowserEvent('load-employee-loan-select');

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

        $payslip = Payslip::find($this->payslipId);

        if ($this->payslipEmployeeLoanId) {
            $loan = PayslipEmployeeLoan::find($this->payslipEmployeeLoanId);

            if ($this->validate()['amount'] != $loan->amount) {
                $payslip->amount += $loan->amount;
                $payslip->save();

                $loan->is_deducted = false;
                $loan->save();
            }
        }

        $payslipEmployeeLoan = PayslipEmployeeLoan::updateOrCreate(
            ['id' => $this->payslipEmployeeLoanId], [
                'payslip_id' => $this->payslipId,
                'employee_loan_id' => $this->validate()['employee_loan_id'],
                'amount' => $this->validate()['amount']
            ]
        );
        
        $payslipEmployeeLoan->save();

        $payslip->update([
            'is_done' => false
        ]);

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

        if ($payslipEmployeeLoan->is_deducted) {
            $payslip->amount += $payslipEmployeeLoan->amount;
            $payslip->total_deductions -= $payslipEmployeeLoan->amount;
            $payslip->save();
        }
        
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
