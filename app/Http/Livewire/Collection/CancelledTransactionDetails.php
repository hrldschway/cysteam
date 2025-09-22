<?php

namespace App\Http\Livewire\Collection;

use App\Models\CollectionTransaction;
use App\Models\CancelTransaction;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use Livewire\Component;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class CancelledTransactionDetails extends Component
{
    use LivewireAlert, AuthorizesRequests;

    public $transactionId;
    public $transaction;
    public $cancelDetails;

    public function mount($id)
    {
        $this->transactionId = $id;
        $this->loadTransaction();
    }

    public function loadTransaction()
    {
        $this->transaction = CollectionTransaction::with([
            'collection.customer',
            'cancelTransaction.user',
            'borrower',
            'loan',
            'amortizationSchedule'
        ])->findOrFail($this->transactionId);

        // Verify this is actually a cancelled transaction
        if ($this->transaction->type !== 'cancel') {
            $this->alert('error', 'This transaction is not a cancelled transaction.');
            return redirect()->route('collections.getCancelledTransactions');
        }

        $this->cancelDetails = $this->transaction->cancelTransaction;
    }

    public function goBack()
    {
        return redirect()->route('collections.getCancelledTransactions');
    }

    public function render()
    {
        return view('livewire.collection.cancelled-transaction-details');
    }
}
