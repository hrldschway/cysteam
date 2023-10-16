<?php

namespace App\Http\Livewire\PettyCashes\Disbursements;

use App\Models\AccountTitle;
use App\Models\Liquidation;
use App\Models\PettyCash;
use App\Models\PettyCashDisbursement;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $pettyCash;
    public $pettyCashDisbursement;
    public $amount;
    public $supplierName;

    public function rules()
    {
        if ($this->pettyCashDisbursement && $this->pettyCashDisbursement->id && $this->pettyCash) {
            $remainingAmount = $this->pettyCash->remaining_amount + $this->amount;
        }

        return [
            'pettyCashDisbursement.supplier_id' => ['bail', 'required', 'exists:suppliers,id'],
            'pettyCashDisbursement.account_title_id' => ['bail', 'required', 'exists:account_titles,id'],
            'pettyCashDisbursement.reference' => ['bail', 'nullable'],
            'pettyCashDisbursement.particulars' => ['bail', 'required'],
            'amount' => ['required', 'numeric', 
                        $this->pettyCashDisbursement->id 
                            ? 'lte:' . $remainingAmount
                            : 'lte:' . $this->pettyCash->remaining_amount]
        ];
    }

    public function mount($pettyCashId, $pettyCashDisbursementId = null)
    {
        $this->pettyCash = PettyCash::find($pettyCashId);
        $this->pettyCashDisbursement = PettyCashDisbursement::findOrNew($pettyCashDisbursementId);

        if ($this->pettyCashDisbursement->id) {
            $this->supplierName = $this->pettyCashDisbursement->supplier->name;
            $this->amount = $this->pettyCashDisbursement->amount;
        }
    }

    public function save($type)
    {
        $this->validate();

        $statusMessage = $this->pettyCashDisbursement->id ? 
        'The petty cash disbursement was successfully updated.' : 
        'The petty cash disbursement was successfully created.';
        
        $this->pettyCashDisbursement->petty_cash_id = $this->pettyCash->id;
        $this->pettyCashDisbursement->amount = $this->amount;
        $this->pettyCashDisbursement->save();

        if ($type == 'create') {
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
        }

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

        return view('livewire.petty-cashes.disbursements.form', 
            compact('accountTitles'));
    }
}
