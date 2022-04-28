<?php

namespace App\Http\Livewire\EmployeeLoans;

use App\Models\EmployeeLoan;
use App\Models\EmployeeLoanPayment;
use Livewire\Component;
use Livewire\WithPagination;

class Show extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $employeeLoanId, $employeeId;

    public $isModal = false;
    public $isButtonEnabled = true;

    public $payslip_id, $amount;

    protected function rules()
    {
        return [
            'payslip_id' => ['nullable', 'exists:payslips,id'],
            'amount' => ['required', 'numeric', 'gt:0']
        ];
    }

    protected function validationAttributes()
    {
        return [
            'payslip_id' => 'payslip'  
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    private function resetForm()
    {
        $this->reset([
            'payslip_id',
            'amount',
            'isButtonEnabled'
        ]);
    }

    public function openCreateModal()
    {
        $this->resetForm();

        $this->dispatchBrowserEvent('load-loan-payment-payslips');

        $this->isModal = true;
    }

    public function store()
    {
        $validatedData = $this->validate();

        if (!$this->isButtonEnabled) {
            return;
        }

        $this->isButtonEnabled = false;

        $employeeLoanPayment = new EmployeeLoanPayment($validatedData);
        $employeeLoanPayment->employee_loan_id = $this->employeeLoanId;
        $employeeLoanPayment->save();

        $employeeLoan = $employeeLoanPayment->employeeLoan;
        $employeeLoan->balance = $employeeLoan->balance - $employeeLoanPayment->amount;
        $employeeLoan->save();

        session()->flash('message', 'Payment was added!');

        $this->closeModal();
    }

    public function closeModal()
    {
        $this->isModal = false;
        $this->emit('reset-loan-payment-select-options');
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function mount($employeeLoanId)
    {
        $this->employeeLoanId = $employeeLoanId;

        $employeeLoan = EmployeeLoan::find($this->employeeLoanId);
        $this->employeeId = $employeeLoan->employee->id;
    }

    public function render()
    {
        $employeeLoan = EmployeeLoan::find($this->employeeLoanId);
        $employeeLoanPayments = $employeeLoan->employeeLoanPayments()->paginate();

        return view('livewire.employee-loans.show', compact('employeeLoan', 'employeeLoanPayments'));
    }
}
