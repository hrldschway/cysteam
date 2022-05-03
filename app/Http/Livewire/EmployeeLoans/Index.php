<?php

namespace App\Http\Livewire\EmployeeLoans;

use App\Models\EmployeeLoan;
use App\Models\Payable;
use App\Models\PayableTransaction;
use App\Traits\PayableTransactionTrait;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination, PayableTransactionTrait;

    protected $paginationTheme = 'bootstrap';

    public $search;
    public $isModal = false;
    public $isEditLoanModal = false;
    public $isButtonEnabled = true;

    public $employeeLoanId, $employee_id, $employee_benefit_type_id, $title, $loan_amount, $contribution_amount, $employeeName, $employeeBenefitName;

    protected function rules()
    {
        return [
            'employee_id' => ['required', 'exists:employees,id'],
            'employee_benefit_type_id' => ['nullable', 'exists:employee_benefit_types,id'],
            'title' => ['required'],
            'loan_amount' => ['required', 'numeric', 'gt:0'],
            'contribution_amount' => ['nullable', 'numeric', 'gt:0']
        ];
    }

    protected function validationAttributes()
    {
        return [
            'employee_id' => 'employee',
            'employee_benefit_type_id' => 'employee benefit'
        ];
    }

    private function resetForm()
    {
        $this->reset([
            'employeeLoanId',
            'employee_id',
            'employee_benefit_type_id',
            'title',
            'loan_amount',
            'contribution_amount',
            'isButtonEnabled',
            'employeeName',
            'employeeBenefitName'
        ]);
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function openCreateModal()
    {
        $this->resetForm();
        $this->dispatchBrowserEvent('load-employee-loans-select-options');

        $this->isModal = true;
    }

    public function openLoanEditModal(EmployeeLoan $employeeLoan)
    {
        $this->resetForm();
        
        $this->employeeLoanId = $employeeLoan->id;
        $this->employee_id = $employeeLoan->employee->id;
        $this->employeeName = $employeeLoan->employee->full_name;

        if ($employeeLoan->employeeBenefitType) {
            $this->employee_benefit_type_id = $employeeLoan->employeeBenefitType->id;
            $this->employeeBenefitName = $employeeLoan->employeeBenefitType->name;
        }

        $this->title = $employeeLoan->title;
        $this->loan_amount = $employeeLoan->loan_amount;
        $this->contribution_amount = $employeeLoan->contribution_amount;

        $this->dispatchBrowserEvent('load-employee-loans-select-options');

        $this->isModal = true;
        $this->isEditLoanModal = true;
    }

    public function closeModal()
    {
        $this->isModal = false;
        $this->isEditLoanModal = false;
        $this->emit('reset-employee-loan-select-options');
    }

    public function store()
    {
        $validatedData = $this->validate();
        
        if (!$this->isButtonEnabled) {
            return;
        }

        $this->isButtonEnabled = false;

        $loan = EmployeeLoan::find($this->employeeLoanId);
        $originalAmount = object_get($loan, 'loan_amount', 0);

        $employeeLoan = EmployeeLoan::updateOrCreate(
            ['id' => $this->employeeLoanId],
            [
                'employee_id' => $validatedData['employee_id'],
                'title' => $validatedData['title'],
                'loan_amount' => $validatedData['loan_amount'],
                'contribution_amount' => $validatedData['contribution_amount']
            ]
        );

        $employeeLoan->employee_benefit_type_id = null;

        if ($validatedData['employee_benefit_type_id']) {
            $employeeLoan->employee_benefit_type_id = $validatedData['employee_benefit_type_id'];
        }

        $employeeLoan->balance = $validatedData['loan_amount'];
        $employeeLoan->save();

        $payable = $this->generatePayable($employeeLoan);

        $payableTransaction = PayableTransaction::where('payable_id', $payable->id)
            ->where('source_type', EmployeeLoan::class)
            ->where('source_id', $employeeLoan->id)->first();

        if ($payableTransaction) {
            $payableTransaction->amount = $employeeLoan->loan_amount;
            $payableTransaction->balance = $employeeLoan->loan_amount;
            $payableTransaction->save();

            $payable->balance -= $originalAmount;
            $payable->balance += $payableTransaction->amount;
            $payable->save();
        } else {
            $this->createPayableTransaction($employeeLoan, $payable->id, $employeeLoan->loan_amount, 'add');
        }

        session()->flash('message', 'Loan was added!');

        $this->closeModal();
    }

    public function generatePayable(EmployeeLoan $employeeLoan)
    {
        $employee = $employeeLoan->employee;

        $payable = Payable::firstOrNew([
            'partner_type' => get_class($employee),
            'partner_id' => $employee->id,
        ]);

        $payable->balance = $payable->balance ?? 0;
        $payable->last_payment = $payable->last_payment ?? 0;
        $payable->last_payment_at = $payable->last_payment_at ?? null;
        $payable->save();

        return $payable;
    }

    public function deleteEmployeeLoan(EmployeeLoan $employeeLoan)
    {
        $this->dispatchBrowserEvent('swal:confirmDeleteEmployeeLoan', ['employeeLoanId' => $employeeLoan->id]);
    }

    public function confirmDeleteEmployeeLoan(EmployeeLoan $employeeLoan)
    {
        $employee = $employeeLoan->employee;
        $payable = $employee->payable;

        if ($payable) {
            $payableTransaction = PayableTransaction::where('payable_id', $payable->id)
            ->where('source_type', EmployeeLoan::class)
            ->where('source_id', $employeeLoan->id)->first();

            if ($payableTransaction && $payableTransaction->disbursements->isEmpty()) {
                $payable->balance -= $payableTransaction->amount;
                $payable->save();

                $payableTransaction->delete();
            }
        }

        $employeeLoan->delete();
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    private function getEmployeeLoans()
    {
        $employeeLoans = EmployeeLoan::query();

        if ($this->search) {
            $employeeLoans->where(function ($query) {
                $query->where('title', 'LIKE', '%' . $this->search . '%')
                    ->orWhereHas('employee', function ($query) {
                        $query->where('first_name', 'LIKE', '%' . $this->search . '%')
                            ->orWhere('middle_name', 'LIKE', '%' . $this->search . '%')
                            ->orWhere('last_name', 'LIKE', '%' . $this->search . '%');
                    })->orWhereHas('employeeBenefitType', function ($query) {
                        $query->where('name', 'LIKE', '%' . $this->search . '%');
                    });
            });
        }

        return $employeeLoans->paginate();
    }

    public function render()
    {
        $employeeLoans = $this->getEmployeeLoans();

        return view('livewire.employee-loans.index', compact('employeeLoans'));
    }
}
