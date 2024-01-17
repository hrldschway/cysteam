<?php

namespace App\Http\Livewire\Reports\Payments;

use App\Models\Payment;
use App\Traits\CustomWithPagination;
use Livewire\Component;

class Details extends Component
{
    use CustomWithPagination;

    protected $paginationTheme = 'bootstrap';

    public $payment;

    public function mount($paymentId)
    {
        $this->payment = Payment::find($paymentId);
    }

    public function render()
    {
        $walletTransactions = $this->payment->walletTransactions()->paginate();

        return view('livewire.reports.payments.details', 
            compact('walletTransactions'));
    }
}
