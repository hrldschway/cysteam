<?php

namespace App\Http\Livewire\NetworkFlowOperations\NetworkFlowForms;

use App\Enums\NetworkFlowOperationState;
use App\Enums\NetworkFlowOperationType;
use App\Models\BadOrder;
use App\Models\Cart;
use App\Models\NetworkFlowOperation;
use App\Models\NetworkFlowOperationGeneric;
use Carbon\Carbon;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class BadOrderForm extends ModalComponent
{
    use LivewireAlert;

    public $cart;
    public $networkFlowOperation;
    public $networkFlowOperationGeneric;
    public $badOrderName;

    protected function rules()
    {
        return [
            'networkFlowOperationGeneric.source_id' => ['bail', 'required', 'exists:bad_orders,id'],
            'networkFlowOperationGeneric.date' => ['bail', 'nullable', 'date'],
        ];
    }

    public function mount($networkFlowOperationId, $networkFlowOperationGenericId = null)
    {
        $this->networkFlowOperation = NetworkFlowOperation::find($networkFlowOperationId);
        $this->networkFlowOperationGeneric = NetworkFlowOperationGeneric::findOrNew($networkFlowOperationGenericId);
        $this->cart = Cart::find($this->networkFlowOperation->source_id);

        if ($this->networkFlowOperationGeneric->id) {
            $badOrder = BadOrder::find($this->networkFlowOperationGeneric->source_id);
            $this->badOrderName = $badOrder->reference_number . ' - ' . '₱' . number_format($badOrder->amount, 2);
            $this->networkFlowOperationGeneric->date = $this->networkFlowOperationGeneric->date ? 
            Carbon::parse($this->networkFlowOperationGeneric->date)->format('F j, Y') : null;
        }
    }

    public function notApplicable()
    {
        $this->networkFlowOperation->state = NetworkFlowOperationState::COMPLETED;
        $this->networkFlowOperation->user_id = auth()->user()->id;
        $this->networkFlowOperation->save();

        $nextNFO = NetworkFlowOperation::where('source_id', $this->cart->id)
        ->where('type', NetworkFlowOperationType::SALES_RETURN)->first();

        if ($nextNFO->state == NetworkFlowOperationState::IN_PROGRESS) {
            $this->cart->nfo_state = NetworkFlowOperationType::BAD_ORDER;
            $this->cart->save();
        }

        $this->closeModal();
        $this->emitTo('network-flow-operations.nfo-index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => $this->networkFlowOperation->type . ' was successfully updated.',
        ]);
    }

    public function save()
    {
        $this->validate();

        $this->networkFlowOperation->state = NetworkFlowOperationState::COMPLETED;
        $this->networkFlowOperation->user_id = auth()->user()->id;
        $this->networkFlowOperation->save();

        $this->networkFlowOperationGeneric->network_flow_operation_id = $this->networkFlowOperation->id;
        $this->networkFlowOperationGeneric->source_id = $this->networkFlowOperationGeneric->source_id;
        $this->networkFlowOperationGeneric->source_type = BadOrder::class;
        $this->networkFlowOperationGeneric->type = 'Bad Order';
        $this->networkFlowOperationGeneric->date = isset($this->networkFlowOperationGeneric->date) ? Carbon::parse($this->networkFlowOperationGeneric->date)->format('Y-m-d') : null;
        $this->networkFlowOperationGeneric->save();
        
        $nextNFO = NetworkFlowOperation::where('source_id', $this->cart->id)
        ->where('type', NetworkFlowOperationType::SALES_RETURN)->first();

        if ($nextNFO->state == NetworkFlowOperationState::IN_PROGRESS) {
            $this->cart->nfo_state = NetworkFlowOperationType::BAD_ORDER;
            $this->cart->save();
        }
        
        $this->closeModal();
        $this->emitTo('network-flow-operations.nfo-index', 'refresh');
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
