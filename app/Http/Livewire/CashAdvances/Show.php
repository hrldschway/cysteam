<?php

namespace App\Http\Livewire\CashAdvances;

use App\Enums\CashAdvanceTransactionType;
use App\Models\CashAdvance;
use Livewire\Component;
use Livewire\WithPagination;

class Show extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search;
    public $cashAdvanceId;
    
    public $employee_id, $payslip_id, $transaction_type, $amount, $date;
    public $isCreateModal = false;
    public $hasCashAdvance = true;

    public function openCreateModal()
    {
        // $this->resetForm();
        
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

    public function hydrate()
    {
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function mount($cashAdvanceId)
    {
        $this->cashAdvanceId = $cashAdvanceId;
    }

    public function render()
    {
        $cashAdvance = CashAdvance::find($this->cashAdvanceId);
        $cashAdvanceTransactions = $cashAdvance->cashAdvanceTransactions()->paginate();
        $transactionTypes = CashAdvanceTransactionType::getValues();

        return view('livewire.cash-advances.show', compact('cashAdvance', 'cashAdvanceTransactions', 'transactionTypes'));
    }
}
