<?php

namespace App\Http\Livewire\Disbursement;

use App\Models\Disbursement;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;

    public $disbursement;

    protected function rules()
    {
        return [
            'disbursement.particulars' => ['bail', 'nullable']
        ];
    }

    public function mount($disbursementId)
    {
        $this->disbursement = Disbursement::find($disbursementId);
    }

    public function save()
    {
        $this->validate();
        
        $this->disbursement->particulars = $this->disbursement->particulars;
        $this->disbursement->save();

        $this->closeModal();
        $this->emitTo('disbursement.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'The disbursement particulars was successfully updated.',
        ]);
    }

    public function render()
    {
        return view('livewire.disbursement.form');
    }
}
