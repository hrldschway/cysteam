<?php

namespace App\Http\Livewire\CustomerGroups;

use App\Models\CustomerGroup;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class Form extends ModalComponent
{
    use LivewireAlert;
    
    public $customerGroup;

    protected function rules()
    {
        return [
            'customerGroup.name' => ['bail', 'required'],
            'customerGroup.description' => ['bail', 'required']
        ];
    }

    public function mount($customerGroupId = null)
    {
        $this->customerGroup = CustomerGroup::findOrNew($customerGroupId);
    }

    public function save()
    {
        $this->validate();

        $statusMessage = $this->customerGroup->id ?
        'The customer group was successfully updated.' :
        'The customer group was successfully created.';

        $this->customerGroup->save();

        $this->closeModal();
        $this->emitTo('customer-groups.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);

    }

    public function render()
    {
        return view('livewire.customer-groups.form');
    }
}
