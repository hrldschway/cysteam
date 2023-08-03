<?php

namespace App\Http\Livewire\NetworkFlowOperations\NetworkFlowForms;

use App\Enums\NetworkFlowOperationState;
use App\Enums\NetworkFlowOperationType;
use App\Models\Cart;
use App\Models\NetworkFlowOperation;
use App\Models\NetworkFlowOperationCounter;
use Carbon\Carbon;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class CounteringForm extends ModalComponent
{
    use LivewireAlert;

    public $cart;
    public $networkFlowOperation;
    public $networkFlowOperationCounter;
    public $selectedEmployeeName;

    protected function rules()
    {
        return [
            'networkFlowOperationCounter.date' => ['bail', 'required', 'date'],
            'networkFlowOperationCounter.employee_id' => ['bail', 'nullable', 'exists:employees,id'],
            'networkFlowOperationCounter.office' => ['bail', 'nullable']
        ];
    }

    public function mount($networkFlowOperationId, $networkFlowOperationCounterId = null)
    {
        $this->networkFlowOperation = NetworkFlowOperation::find($networkFlowOperationId);
        $this->networkFlowOperationCounter = NetworkFlowOperationCounter::findOrNew($networkFlowOperationCounterId);
        $this->cart = Cart::find($this->networkFlowOperation->source_id);

        if ($this->networkFlowOperationCounter->employee_id) {
            $this->selectedEmployeeName = $this->networkFlowOperationCounter->employee->full_name;
        }

        if ($this->networkFlowOperationCounter->id) {
            $this->networkFlowOperationCounter->date = Carbon::parse($this->networkFlowOperationCounter->date)->format('F j, Y');
        }
    }

    public function notApplicable()
    {
        $this->networkFlowOperation->state = NetworkFlowOperationState::COMPLETED;
        $this->networkFlowOperation->user_id = auth()->user()->id;
        $this->networkFlowOperation->save();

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

        $this->networkFlowOperationCounter->network_flow_operation_id = $this->networkFlowOperation->id;
        $this->networkFlowOperationCounter->date = Carbon::parse($this->networkFlowOperationCounter->date)->format('Y-m-d');
        $this->networkFlowOperationCounter->save();
        
        $nextNFO = NetworkFlowOperation::where('source_id', $this->cart->id)
        ->where('type', NetworkFlowOperationType::COLLECTION)->first();

        if ($nextNFO->state != NetworkFlowOperationState::COMPLETED) {
            $this->cart->nfo_state = NetworkFlowOperationType::COUNTERING;
            $this->cart->save();
        }
        
        $this->closeModal();
        $this->emitTo('network-flow-operations.nfo-index', 'refresh');
        $this->alert('success', '', [
            'position' => 'center',
            'timer' => 3000,
            'toast' => false,
            'text' => 'Countering was successfully updated.',
        ]);
    }

    public function render()
    {
        return view('livewire.network-flow-operations.network-flow-forms.countering-form');
    }
}
