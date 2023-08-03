<?php

namespace App\Http\Livewire\NetworkFlowOperations\NetworkFlowForms;

use App\Enums\NetworkFlowOperationState;
use App\Enums\NetworkFlowOperationType;
use App\Models\Cart;
use App\Models\CollectionTransaction;
use App\Models\NetworkFlowOperation;
use Carbon\Carbon;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class DueDateForm extends ModalComponent
{
    use LivewireAlert;

    public $cart;
    public $dueDate;
    public $networkFlowOperation;
    public $collectionTransaction;

    public function rules()
    {
        return [
            'dueDate' => ['bail', 'required', 'date']
        ];
    }

    public function mount($networkFlowOperationId)
    {
        $this->networkFlowOperation = NetworkFlowOperation::find($networkFlowOperationId);
        $this->cart = Cart::find($this->networkFlowOperation->source_id);
        $this->collectionTransaction = CollectionTransaction::where('source_id', $this->cart->id)
            ->where('source_type', get_class($this->cart))->first();

        $this->dueDate = Carbon::parse($this->collectionTransaction->due_date_at)->format('F j, Y');
    }

    public function save()
    {
        $this->validate();
        
        $this->collectionTransaction->due_date_at = Carbon::parse($this->dueDate)->format('Y-m-d');
        $this->collectionTransaction->save();

        $this->networkFlowOperation->state = NetworkFlowOperationState::COMPLETED;
        $this->networkFlowOperation->user_id = auth()->user()->id;
        $this->networkFlowOperation->save();
        
        $nextNFO = NetworkFlowOperation::where('source_id', $this->cart->id)
            ->where('type', NetworkFlowOperationType::DELIVERY_SCHEDULE)->first();

        if ($nextNFO->state == NetworkFlowOperationState::IN_PROGRESS) {
            $this->cart->nfo_state = NetworkFlowOperationType::DUE_DATE;
            $this->cart->save();
        }
        
        $this->closeModal();
        $this->emitTo('network-flow-operations.nfo-index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'Due date was successfully updated.',
        ]);
    }

    public function render()
    {
        return view('livewire.network-flow-operations.network-flow-forms.due-date-form');
    }
}
