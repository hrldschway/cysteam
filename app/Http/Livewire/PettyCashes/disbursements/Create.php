<?php

namespace App\Http\Livewire\PettyCashes\Disbursements;

use App\Models\AccountTitle;
use App\Models\Liquidation;
use App\Models\PettyCash;
use App\Models\PettyCashDisbursement;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Create extends ModalComponent
{
    use LivewireAlert;

    public $pettyCash;
    public $pettyCashDisbursement;

    public function rules()
    {
        return [
            'pettyCashDisbursement.supplier_id' => ['bail', 'required', 'exists:suppliers,id'],
            'pettyCashDisbursement.account_title_id' => ['bail', 'required', 'exists:account_titles,id'],
            'pettyCashDisbursement.reference' => ['bail', 'nullable'],
            'pettyCashDisbursement.particulars' => ['bail', 'required'],
            'pettyCashDisbursement.amount' => ['required', 'numeric', 'lte:' . $this->pettyCash->remaining_amount]
        ];
    }

    public function mount($pettyCashId, $pettyCashDisbursementId = null)
    {
        $this->pettyCash = PettyCash::find($pettyCashId);
        $this->pettyCashDisbursement = PettyCashDisbursement::findOrNew($pettyCashDisbursementId);
    }

    public function save()
    {
        $this->validate();

        $statusMessage = 'The petty cash disbursement was successfully created.';
        
        $this->pettyCashDisbursement->petty_cash_id = $this->pettyCash->id;
        $this->pettyCashDisbursement->save();
        
        $amount = $this->pettyCash->pettyCashDisbursements()->whereDoesntHave('liquidation')->sum('amount');

        $liquidation = Liquidation::where('petty_cash_id', $this->pettyCash->id)->where('is_liquidated', false)->first();
        
        if (!$liquidation) {
            $liquidation = new Liquidation();
            $liquidation->petty_cash_id = $this->pettyCash->id;
            $liquidation->series_id = date($this->pettyCash->id . 'YmdHi');
        }

        $liquidation->amount = $liquidation->amount + $amount;
        $liquidation->save();

        $this->pettyCashDisbursement->liquidation_id = $liquidation->id;
        $this->pettyCashDisbursement->save();

        $this->pettyCash->is_submitted = false;
        $this->pettyCash->save();

        $this->closeModal();
        $this->emitTo('petty-cashes.disbursements.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function render()
    {
        $accountTitles = AccountTitle::select('id', 'name')->get();

        return view('livewire.petty-cashes.disbursements.create', 
            compact('accountTitles'));
    }
}
