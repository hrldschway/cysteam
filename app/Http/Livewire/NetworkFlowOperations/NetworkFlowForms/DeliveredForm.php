<?php

namespace App\Http\Livewire\NetworkFlowOperations\NetworkFlowForms;

use App\Enums\NetworkFlowOperationState;
use App\Enums\NetworkFlowOperationType;
use App\Models\Cart;
use App\Models\NetworkFlowOperation;
use App\Models\NetworkFlowOperationDelivery;
use Carbon\Carbon;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class DeliveredForm extends ModalComponent
{
    use LivewireAlert;

    public $cart;
    public $networkFlowOperation;
    public $networkFlowOperationDelivery;
    public $selectedEmployeeName;

    protected function rules()
    {
        return [
            'networkFlowOperationDelivery.date' => ['bail', 'required', 'date'],
            'networkFlowOperationDelivery.received_by' => ['bail', 'nullable'],
            'networkFlowOperationDelivery.plate_number' => ['bail', 'nullable'],
            'networkFlowOperationDelivery.driver' => ['bail', 'nullable'],
            'networkFlowOperationDelivery.employee_id' => ['bail', 'required', 'exists:employees,id']
        ];
    }

    public function mount($networkFlowOperationId, $networkFlowOperationDeliveryId = null)
    {
        $this->networkFlowOperation = NetworkFlowOperation::find($networkFlowOperationId);
        $this->networkFlowOperationDelivery = NetworkFlowOperationDelivery::findOrNew($networkFlowOperationDeliveryId);
        $this->cart = Cart::find($this->networkFlowOperation->source_id);

        if ($this->networkFlowOperationDelivery->id) {
            $this->networkFlowOperationDelivery->date = Carbon::parse($this->networkFlowOperationDelivery->date)->format('F j, Y');
            $this->selectedEmployeeName = $this->networkFlowOperationDelivery->employee->full_name;
        }
    }

    public function save()
    {
        $this->validate();

        $this->networkFlowOperation->state = NetworkFlowOperationState::COMPLETED;
        $this->networkFlowOperation->user_id = auth()->user()->id;
        $this->networkFlowOperation->save();

        $this->networkFlowOperationDelivery->network_flow_operation_id = $this->networkFlowOperation->id;
        $this->networkFlowOperationDelivery->date = Carbon::parse($this->networkFlowOperationDelivery->date)->format('Y-m-d');
        $this->networkFlowOperationDelivery->save();
        
        $nextNFO = NetworkFlowOperation::where('source_id', $this->cart->id)
            ->where('type', NetworkFlowOperationType::BAD_ORDER)->first();

        if ($nextNFO->state == NetworkFlowOperationState::IN_PROGRESS) {
            $this->cart->nfo_state = NetworkFlowOperationType::DELIVERED;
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
        return view('livewire.network-flow-operations.network-flow-forms.delivered-form');
    }
}
