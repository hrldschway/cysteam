<?php

namespace App\Http\Livewire\NetworkFlowOperations\NetworkFlowForms;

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

    public function mount($cartId, $networkFlowOperationId)
    {
        $this->cart = Cart::find($cartId);
        $this->networkFlowOperation = NetworkFlowOperation::find($networkFlowOperationId);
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

        $this->networkFlowOperation->state = 'Completed';
        $this->networkFlowOperation->user_id = auth()->user()->id;
        $this->networkFlowOperation->save();
        
        $this->closeModal();
        $this->emitTo('network-flow-operations.index', 'refresh');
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
