<?php

namespace App\Http\Livewire\CashAdvances;

use App\Enums\CashAdvanceTransactionType;
use App\Models\CashAdvance;
use App\Models\CashAdvanceTransaction;
use Livewire\Component;
use Livewire\WithPagination;

class Show extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $cashAdvanceId;
    
    public $employee_id, $payslip_id, $amount, $date;
    public $isCreateModal = false;
    public $hasCashAdvance = true;

    protected function rules()
    {
        return [
            'payslip_id' => ['nullable', 'exists:payslips,id'],
            'amount' => ['required', 'numeric', 'gt:0'],
            'date' => ['required', 'date'],
        ];
    }

    protected function validationAttributes()
    {
        return [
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
            'payslip_id',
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
        
        $cashAdvance = CashAdvance::find($this->cashAdvanceId);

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

        session()->flash('message', 'Cash Advances was added!');
        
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

    public function mount($cashAdvanceId)
    {
        $this->cashAdvanceId = $cashAdvanceId;

        $cashAdvance = CashAdvance::find($this->cashAdvanceId);
        $this->employee_id = $cashAdvance->employee->id;
    }

    public function render()
    {
        $cashAdvance = CashAdvance::find($this->cashAdvanceId);
        $cashAdvanceTransactions = $cashAdvance->cashAdvanceTransactions()->paginate();
        $transactionTypes = CashAdvanceTransactionType::getValues();

        return view('livewire.cash-advances.show', compact('cashAdvance', 'cashAdvanceTransactions', 'transactionTypes'));
    }
}
