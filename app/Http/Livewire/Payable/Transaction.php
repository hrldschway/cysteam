<?php

namespace App\Http\Livewire\Payable;

use App\Models\Payable;
use App\Models\PayableTransaction;
use Livewire\Component;
use Livewire\WithPagination;

class Transaction extends Component
{
    use WithPagination;

    protected $paginationTheme  = 'bootstrap';

    public $payableId;

    public $selectedPayableTransaction;

    public function mount($payableId)
    {
        $this->payableId = $payableId;
    }

    public function render()
    {   
        $payable = Payable::find($this->payableId);

        $payableTransactions = PayableTransaction::where('payable_id', $payable->id)
            ->when($this->selectedPayableTransaction == 'isExpense', function($query){
                $query->where('source_type', '=', 'App\Models\ExpenseDistribution');
            })
            ->when($this->selectedPayableTransaction == 'isPurchaseOrder', function($query){
                $query->where('source_type', '=', 'App\Models\PurchaseOrder');
            })
            ->when($this->selectedPayableTransaction == 'isAccountPayable', function($query){
                $query->where('source_type', '=', 'App\Models\AccountPayable');
            })
            ->when($this->selectedPayableTransaction == 'isDisbursement', function($query){
                $query->where('source_type', '=', 'App\Models\Disbursement');
            })
            ->orderByDesc('created_at')->get();

        return view('livewire.payable.transaction', compact('payable', 'payableTransactions'));
    }
}
