<?php

namespace App\Http\Livewire\NetworkFlowOperations\NetworkFlowForms;

use App\Enums\NetworkFlowOperationState;
use App\Enums\NetworkFlowOperationType;
use App\Models\Cart;
use App\Models\NetworkFlowOperation;
use App\Models\NetworkFlowOperationWarehouse;
use Carbon\Carbon;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class WarehouseForm extends ModalComponent
{
    use LivewireAlert;

    public $cart;
    public $networkFlowOperation;
    public $networkFlowOperationWarehouse;
    public $selectedEmployeeName;

    protected function rules()
    {
        return [
            'networkFlowOperationWarehouse.date' => ['bail', 'required', 'date'],
            'networkFlowOperationWarehouse.employee_id' => ['bail', 'nullable', 'exists:employees,id'],
            'networkFlowOperationWarehouse.remarks' => ['bail', 'nullable']
        ];
    }

    public function mount($networkFlowOperationId, $networkFlowOperationWarehouseId = null)
    {
        $this->networkFlowOperation = NetworkFlowOperation::find($networkFlowOperationId);
        $this->networkFlowOperationWarehouse = NetworkFlowOperationWarehouse::findOrNew($networkFlowOperationWarehouseId);
        $this->cart = Cart::find($this->networkFlowOperation->source_id);
        // dd($this->cart);

        if ($this->networkFlowOperationWarehouse->employee_id) {
            $this->selectedEmployeeName = $this->networkFlowOperationWarehouse->employee->full_name;
        }

        if ($this->networkFlowOperationWarehouse->id) {
            $this->networkFlowOperationWarehouse->date = Carbon::parse($this->networkFlowOperationWarehouse->date)->format('F j, Y');
        }
    }

    public function save()
    {
        $this->validate();

        $this->networkFlowOperationWarehouse->network_flow_operation_id = $this->networkFlowOperation->id;
        $this->networkFlowOperationWarehouse->date = Carbon::parse($this->networkFlowOperationWarehouse->date)->format('Y-m-d');
        $this->networkFlowOperationWarehouse->save();

        $this->networkFlowOperation->state = 'Completed';
        $this->networkFlowOperation->user_id = auth()->user()->id;
        $this->networkFlowOperation->save();

        $nextNFO = NetworkFlowOperation::where('source_id', $this->cart->id)
            ->where('type', NetworkFlowOperationType::PICKUP)->first();

        if ($nextNFO->state == NetworkFlowOperationState::IN_PROGRESS) {
            $this->cart->nfo_state = NetworkFlowOperationType::WAREHOUSE;
            $this->cart->save();
        }
        
        $this->closeModal();
        $this->emitTo('network-flow-operations.index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'Warehouse was successfully updated.',
        ]);
    }

    public function render()
    {
        return view('livewire.network-flow-operations.network-flow-forms.warehouse-form');
    }
}
