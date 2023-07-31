<?php

namespace App\Http\Livewire\NetworkFlowOperations\NetworkFlowForms;

use App\Enums\NetworkFlowOperationState;
use App\Enums\NetworkFlowOperationType;
use App\Models\Cart;
use App\Models\NetworkFlowOperation;
use App\Models\NetworkFlowOperationGeneric;
use App\Models\SalesReturn;
use Carbon\Carbon;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class SalesReturnForm extends ModalComponent
{
    use LivewireAlert;

    public $cart;
    public $networkFlowOperation;
    public $networkFlowOperationGeneric;
    public $salesReturnName;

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
            $salesReturn = SalesReturn::find($this->networkFlowOperationGeneric->source_id);
            $this->salesReturnName = $salesReturn->reference_number . ' - ' . '₱' . number_format($salesReturn->amount, 2);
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
        ->where('type', NetworkFlowOperationType::COUNTERING)->first();

        if ($nextNFO->state != NetworkFlowOperationState::COMPLETED) {
            $this->cart->nfo_state = NetworkFlowOperationType::SALES_RETURN;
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
        $this->networkFlowOperationGeneric->source_type = SalesReturn::class;
        $this->networkFlowOperationGeneric->type = 'Sales Return';
        $this->networkFlowOperationGeneric->date = isset($this->networkFlowOperationGeneric->date) ? Carbon::parse($this->networkFlowOperationGeneric->date)->format('Y-m-d') : null;
        $this->networkFlowOperationGeneric->save();
        
        $nextNFO = NetworkFlowOperation::where('source_id', $this->cart->id)
        ->where('type', NetworkFlowOperationType::COUNTERING)->first();

        if ($nextNFO->state != NetworkFlowOperationState::COMPLETED) {
            $this->cart->nfo_state = NetworkFlowOperationType::SALES_RETURN;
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
        return view('livewire.network-flow-operations.network-flow-forms.sales-return-form');
    }
}
