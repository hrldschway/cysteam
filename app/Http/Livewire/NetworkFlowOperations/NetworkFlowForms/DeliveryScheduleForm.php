<?php

namespace App\Http\Livewire\NetworkFlowOperations\NetworkFlowForms;

use App\Enums\NetworkFlowOperationState;
use App\Enums\NetworkFlowOperationType;
use App\Models\Cart;
use App\Models\NetworkFlowOperation;
use Carbon\Carbon;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class DeliveryScheduleForm extends ModalComponent
{
    use LivewireAlert;

    public $cart;
    public $networkFlowOperation;

    public function rules()
    {
        return [
            'cart.delivery_date' => ['bail', 'required', 'date']
        ];
    }

    public function mount($networkFlowOperationId)
    {
        $this->networkFlowOperation = NetworkFlowOperation::find($networkFlowOperationId);
        $this->cart = Cart::find($this->networkFlowOperation->source_id);
        $this->cart->delivery_date = Carbon::parse($this->cart->delivery_date)->format('F j, Y');
    }

    public function save()
    {
        $this->validate();

        $statusMessage = $this->cart->delivery_date ?
        'Delivery date was successfully updated.' :
        'Delivery date was successfully created.';
        
        $this->cart->delivery_date = Carbon::parse($this->cart->delivery_date)->format('Y-m-d');
        $this->cart->save();

        $this->networkFlowOperation->state = NetworkFlowOperationState::COMPLETED;
        $this->networkFlowOperation->user_id = auth()->user()->id;
        $this->networkFlowOperation->save();

        $nextNFO = NetworkFlowOperation::where('source_id', $this->cart->id)
            ->where('type', NetworkFlowOperationType::WAREHOUSE)->first();

        if ($nextNFO->state == NetworkFlowOperationState::IN_PROGRESS) {
            $this->cart->nfo_state = NetworkFlowOperationType::DELIVERY_SCHEDULE;
            $this->cart->save();
        }
        
        $this->closeModal();
        $this->emitTo('network-flow-operations.nfo-index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $statusMessage,
        ]);
    }

    public function render()
    {
        return view('livewire.network-flow-operations.network-flow-forms.delivery-schedule-form');
    }
}
