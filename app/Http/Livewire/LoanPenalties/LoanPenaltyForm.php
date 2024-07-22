<?php

namespace App\Http\Livewire\LoanPenalties;

use App\Enums\ChargeType;
use App\Models\LoanPenalty;
use Illuminate\Support\Facades\Auth;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;
use App\Models\Loan;

class LoanPenaltyForm extends ModalComponent
{
    use LivewireAlert;

    public $loanId;
    public $loanPenalty;
	public $loan;

    protected function rules()
    {
        return [
            'loanPenalty.id' => ['bail', 'nullable'],
            'loanPenalty.charge_type' => ['bail', 'required'],
            'loanPenalty.description' => ['bail', 'required'],
            'loanPenalty.amount' => ['bail', 'required', 'numeric'],
        ];
    }

    protected function messages()
    {
        return [
            'loanPenalty.description.required' => 'Description field is required',
            'loanPenalty.amount.required' => 'Amount field is required.',
            'loanPenalty.amount.numeric' => 'Provide a valid amount.',
        ];
    }

    public function mount($loanId, $loanPenaltyId = null)
    {
		$this->loan = Loan::find($loanId);
        $this->loanPenalty = LoanPenalty::findOrNew($loanPenaltyId);
    }

    public function saveLoanPenalty()
    {
        $this->validate();

        $vat = $this->loanPenalty->amount * ($this->loan->vat_percentage ?? 0);
        $statusMessage = 'Loan ' . $this->loanPenalty->charge_type . ' has been created.';
        if ($this->loanPenalty->id) {
            $statusMessage = 'Loan ' . $this->loanPenalty->charge_type . ' has been updated.';
        }

        $this->loanPenalty->loan_id = $this->loan->id;
        $this->loanPenalty->charge_type = $this->loanPenalty->charge_type;
        $this->loanPenalty->description = $this->loanPenalty->description;
        $this->loanPenalty->amount = $this->loanPenalty->amount + $vat;
        $this->loanPenalty->user_id = Auth::user()->id;
        $this->loanPenalty->save();
		
        $this->closeModal();
        $this->emitTo('loan-penalties.loan-penalty-index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function render()
    {
        $chargeTypes = ChargeType::getValues();

        return view('livewire.loan-penalties.loan-penalty-form', compact('chargeTypes'));
    }
}
