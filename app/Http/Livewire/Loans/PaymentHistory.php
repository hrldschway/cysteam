<?php

namespace App\Http\Livewire\Loans;

use App\Models\Loan;
use App\Traits\AmortizationScheduleTrait;
use Livewire\Component;

class PaymentHistory extends Component
{
  use AmortizationScheduleTrait;

  public $loan;

  public function getListeners()
  {
    return [
      'refresh' => '$refresh'
    ];
  }

  public function mount($loanId)
  {
    $this->loan = Loan::find($loanId);
  }

  public function render()
  {
    $payments = $this->getAmortizationPayments($this->loan->id);
    $overDuePayments = $this->getOverduePayments($this->loan);

    return view('livewire.loans.payment-history',  compact(
      'payments',
      'overDuePayments'
    ));
  }
}
