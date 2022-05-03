<?php

namespace App\Http\Livewire\CashAdvances;

use App\Enums\CashAdvanceTransactionType;
use App\Models\CashAdvance;
use App\Models\CashAdvanceTransaction;
use App\Models\Employee;
use App\Models\Payable;
use App\Traits\PayableTransactionTrait;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use LivewireAlert, PayableTransactionTrait, WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public $employee_id, $payslip_id, $amount, $date;
    public $showModal = false;
    public $hasCashAdvance = false;
    public $isButtonEnabled = true;

    protected function rules()
    {
        return [
            'employee_id' => ['required', 'exists:employees,id'],
            'payslip_id' => ['nullable', 'exists:payslips,id'],
            'amount' => ['required', 'numeric', 'gt:0'],
            'date' => ['required', 'date'],
        ];
    }

    protected function validationAttributes()
    {
        return [
            'employee_id' => 'employee',
            'payslip_id' => 'payslip',
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    private function resetForm()
    {
        $this->reset([
            'employee_id',
            'payslip_id',
            'amount',
            'date',
            'isButtonEnabled'
        ]);
    }

    protected function getEmployeePayable()
    {
        $payable = Payable::where('partner_type', Employee::class)
            ->where('partner_id', $this->employee_id)->first();
        if (!$payable) {
            $payable = new Payable([
                'partner_type' => Employee::class,
                'partner_id' => $this->employee_id,
                'balance' => 0,
                'last_payment' => 0,
            ]);
            $payable->save();
        }
        return $payable;
    }

    public function openCreateModal()
    {
        $this->resetForm();

        $this->dispatchBrowserEvent('load-employees');
        $this->dispatchBrowserEvent('load-payslips');

        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->emit('reset-select-options');
    }

    public function store()
    {
        $validatedData = $this->validate();

        if (!$this->isButtonEnabled) {
            return;
        }

        $this->isButtonEnabled = false;

        $cashAdvance = CashAdvance::firstOrNew([
            'employee_id' => $validatedData['employee_id'],
        ]);

        $cashAdvance->amount = $cashAdvance->amount ?? 0;
        $cashAdvance->save();

        $cashAdvanceTransaction = new CashAdvanceTransaction();
        $cashAdvanceTransaction->cash_advance_id = $cashAdvance->id;

        if ($validatedData['payslip_id']) {
            $cashAdvanceTransaction->payslip_id = $validatedData['payslip_id'];
        }

        $cashAdvanceTransaction->transaction_type = CashAdvanceTransactionType::ADD;
        $cashAdvanceTransaction->amount = $validatedData['amount'];
        $cashAdvanceTransaction->date = $validatedData['date'];
        $cashAdvanceTransaction->save();

        $this->updateCashAdvanceAmount($cashAdvance);

        $payable = $this->getEmployeePayable();
        $this->createPayableTransaction($cashAdvanceTransaction, $payable->id, $cashAdvanceTransaction->amount, 'add', null, $cashAdvanceTransaction->date);

        $this->closeModal();

        $this->alert('success', 'Cash Advance', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The cash advance was created.',
        ]);
    }

    public function updateCashAdvanceAmount(CashAdvance $cashAdvance)
    {
        $cashAdvanceAmount = $cashAdvance->cashAdvanceTransactions()->where('transaction_type', CashAdvanceTransactionType::ADD)->sum('amount');
        $subract = $cashAdvance->cashAdvanceTransactions()->where('transaction_type', CashAdvanceTransactionType::SUBRACT)->sum('amount');

        $cashAdvance->amount = $cashAdvanceAmount - $subract;
        $cashAdvance->save();
    }

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function render()
    {
        $cashAdvances = CashAdvance::paginate();
        $transactionTypes = CashAdvanceTransactionType::getValues();

        return view('livewire.cash-advances.index', compact('cashAdvances', 'transactionTypes'));
    }
}
