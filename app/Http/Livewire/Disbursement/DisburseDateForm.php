<?php

namespace App\Http\Livewire\Disbursement;

use App\Models\Disbursement;
use Carbon\Carbon;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class DisburseDateForm extends ModalComponent
{
    use LivewireAlert;

    public $disburseAt;
    public $disbursement;

    protected function rules()
    {
        return [
            'disburseAt' => ['bail', 'required', 'date']
        ];
    }

    public function mount($disbursementId)
    {
        $this->disbursement = Disbursement::find($disbursementId);
        $this->disburseAt = Carbon::parse($this->disbursement->disburse_at)->format('F j, Y');
    }

    public function save()
    {
        $this->validate();
        
        $this->disbursement->disburse_at = Carbon::parse($this->disburseAt)->format('Y-m-d');
        $this->disbursement->save();
       
        $this->closeModal();
        $this->emitTo('disbursement.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The disburse date was successfully updated.',
        ]);
    }

    public function render()
    {
        return view('livewire.disbursement.disburse-date-form');
    }
}
