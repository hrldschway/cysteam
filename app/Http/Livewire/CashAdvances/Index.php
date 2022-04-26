<?php

namespace App\Http\Livewire\CashAdvances;

use App\Enums\CashAdvanceTransactionType;
use App\Models\CashAdvance;
use App\Models\CashAdvanceTransaction;
use BenSampo\Enum\Rules\EnumValue;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;

    public $employee_id, $payslip_id, $transaction_type, $amount, $date;
    public $isCreateModal = false;
    public $hasCashAdvance = false;

    protected function rules()
    {
        return [
            'employee_id' => ['required', 'exists:employees,id'],
            'payslip_id' => ['nullable', 'exists:payslips,id'],
            'transaction_type' => ['required', new EnumValue(CashAdvanceTransactionType::class)],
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
            'transaction_type',
            'amount',
            'date'
        ]);
    }

    public function openCreateModal()
    {
        $this->resetForm();
        
        $this->dispatchBrowserEvent('load-employees');
        $this->dispatchBrowserEvent('load-payslips');
        $this->dispatchBrowserEvent('load-transaction-types');

        $this->isCreateModal = true;
    }

    public function closeModal()
    {
        $this->isCreateModal = false;
        $this->emit('reset-select-options');
    }

    public function store()
    {
        $validatedData = $this->validate();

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

        $cashAdvanceTransaction->transaction_type = $validatedData['transaction_type'];
        $cashAdvanceTransaction->amount = $validatedData['amount'];
        $cashAdvanceTransaction->date = $validatedData['date'];
        $cashAdvanceTransaction->save();

        $this->updateCashAdvanceAmount($cashAdvance);

        $this->closeModal();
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
