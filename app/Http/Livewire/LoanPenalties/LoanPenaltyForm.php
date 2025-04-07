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
    public $amount;

    protected function rules()
    {
        return [
            'loanPenalty.id' => ['bail', 'nullable'],
            'loanPenalty.charge_type' => ['bail', 'required'],
            'loanPenalty.description' => ['bail', 'required'],
            'amount' => ['bail', 'required', 'numeric'],
        ];
    }

    protected function messages()
    {
        return [
            'loanPenalty.description.required' => 'Description field is required',
            'amount.required' => 'Amount field is required.',
            'amount.numeric' => 'Provide a valid amount.',
        ];
    }

    public function mount($loanId, $loanPenaltyId = null)
    {
		$this->loan = Loan::find($loanId);
        $this->loanPenalty = LoanPenalty::findOrNew($loanPenaltyId);

        if ($this->loanPenalty->id) {
            $this->amount = $this->loanPenalty->amount;
        }
    }

    public function save()
    {
        $this->validate();

        $vat = $this->amount * $this->loan->vat_percentage;

        if ($this->loanPenalty->id && $this->amount != $this->loanPenalty->amount) {
            $this->loanPenalty->amount = $this->amount + $vat;
        } elseif ($this->loanPenalty->id && $this->amount == $this->loanPenalty->amount) {
            $this->loanPenalty->amount = $this->loanPenalty->amount;
        } elseif (!$this->loanPenalty->id) {
            $this->loanPenalty->amount = $this->amount + $vat;
        }

        $statusMessage = 'Loan ' . $this->loanPenalty->charge_type . ' has been created.';
        if ($this->loanPenalty->id) {
            $statusMessage = 'Loan ' . $this->loanPenalty->charge_type . ' has been updated.';
        }

        $this->loanPenalty->loan_id = $this->loan->id;
        $this->loanPenalty->charge_type = $this->loanPenalty->charge_type;
        $this->loanPenalty->description = $this->loanPenalty->description;
        $this->loanPenalty->user_id = Auth::user()->id;
        $this->loanPenalty->save();
		
        $this->closeModal();
        $this->emitTo('loan-penalties.loan-penalty-index', 'refresh');
        $this->emitTo('loans.pending-charges.index', 'refresh');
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
