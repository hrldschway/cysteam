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

    public $amount, $remarks;

    protected function rules()
    {
        return [
            'amount' => ['required', 'numeric', 'gt:0'],
            'remarks' => ['nullable'],
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    private function resetForm()
    {
        $this->reset([
            'amount',
            'remarks',
            'isButtonEnabled'
        ]);
    }

    public function openCreateModal()
    {
        $this->resetForm();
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
