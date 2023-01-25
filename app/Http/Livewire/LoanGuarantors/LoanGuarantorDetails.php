<?php

namespace App\Http\Livewire\LoanGuarantors;

use App\Models\LoanGuarantor;
use LivewireUI\Modal\ModalComponent;

class LoanGuarantorDetails extends ModalComponent
{
    public $loanGuarantor;

    public function mount($loanGuarantorId)
    {
        $this->loanGuarantor = LoanGuarantor::find($loanGuarantorId);
    }

    public function render()
    {
        return view('livewire.loan-guarantors.loan-guarantor-details');
    }
}
