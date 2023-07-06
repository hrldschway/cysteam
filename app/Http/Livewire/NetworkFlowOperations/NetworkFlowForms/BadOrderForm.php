<?php

namespace App\Http\Livewire\NetworkFlowOperations\NetworkFlowForms;

use App\Enums\NetworkFlowOperationState;
use App\Models\NetworkFlowOperation;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class BadOrderForm extends ModalComponent
{
    use LivewireAlert;

    public $networkFlowOperation;
    public $isCompleted;

    protected function rules()
    {
        return [
            'isCompleted' => ['bail', 'boolean']
        ];
    }

    public function mount($networkFlowOperationId)
    {
        $this->networkFlowOperation = NetworkFlowOperation::find($networkFlowOperationId);
    }

    public function save()
    {
        $this->networkFlowOperation->state = NetworkFlowOperationState::COMPLETED;
        $this->networkFlowOperation->user_id = auth()->user()->id;
        $this->networkFlowOperation->save();
        
        $this->closeModal();
        $this->emitTo('network-flow-operations.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $this->networkFlowOperation->type . ' was successfully updated.',
        ]);
    }

    public function render()
    {
        return view('livewire.network-flow-operations.network-flow-forms.bad-order-form');
    }
}
