<?php

namespace App\Http\Livewire\Claim;

use App\Models\Claim;
use App\Models\Employee;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $claim;
    public $partnerName;
    public $claimTypeTitle;
    public $partner, $claimType, $amount;

    protected function rules()
    {
        return [
            'partner' => ['bail', 'required'],
            'claimType' => ['bail', 'required', 'exists:claim_types,id'],
            'amount' => ['bail', 'numeric', 'required']
        ];
    }

    public function mount($claimId = null)
    {
        $this->claim = Claim::findOrNew($claimId);

        if ($this->claim->id) {
            $this->partner = $this->claim->partner_id . '-' . $this->claim->partner_type;
            $this->claimType = $this->claim->claim_type_id;
            $this->amount = $this->claim->amount;
            $this->partnerName = $this->claim->partner_type == Employee::class ? $this->claim->partner->full_name : $this->claim->partner->name;
            $this->claimTypeTitle = $this->claim->claimType->title;
        }
    }

    public function save()
    {
        $this->validate();

        $statusMessage = $this->claim->id ?
        'The claim was successfully updated.' :
        'The claim was successfully created.';

        $partner = explode('-', $this->partner);
        $partnerId = $partner[0];
        $partnerType = $partner[1];

        $this->claim->partner_id = $partnerId;
        $this->claim->partner_type = $partnerType;
        $this->claim->claim_type_id = $this->claimType;
        $this->claim->amount = $this->amount;
        $this->claim->save();

        $this->closeModal();
        $this->emitTo('claim.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function render()
    {
        return view('livewire.claim.form');
    }
}
