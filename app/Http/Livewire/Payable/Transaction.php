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

    public function confirmCancel($payableId, $payableTransactionId)
    {
      return redirect()->route('payableTransactions.cancel', [$payableId, $payableTransactionId]);
    }

    public function confirm($payableId, $payableTransactionId)
    {
        $this->dispatchBrowserEvent('swal:confirm', ['payableId' => $payableId, 'payableTransactionId' => $payableTransactionId]);
    }

    public function mount($payableId)
    {
        $this->payableId = $payableId;
    }

    public function render()
    {
        $payable = Payable::find($this->payableId);

        $payableTransactions = PayableTransaction::where('payable_id', $payable->id)
            ->when($this->selectedPayableTransaction == 'isExpense', function($query){
                $query->where('source_type', '=', 'App\Models\Expense');
            })
            ->when($this->selectedPayableTransaction == 'isPurchaseOrder', function($query){
                $query->where('source_type', '=', 'App\Models\PurchaseOrder');
            })
            ->when($this->selectedPayableTransaction == 'isDisbursement', function($query){
                $query->where('source_type', '=', 'App\Models\Disbursement');
            })
            ->orderByDesc('created_at')->paginate();

        return view('livewire.payable.transaction', compact('payable', 'payableTransactions'));
    }
}
