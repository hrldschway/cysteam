<?php

namespace App\Http\Livewire\NetworkFlowOperations\NetworkFlowForms;

use App\Enums\NetworkFlowOperationState;
use App\Enums\NetworkFlowOperationType;
use App\Enums\PaymentType;
use App\Models\Cart;
use App\Models\Employee;
use App\Models\NetworkFlowOperation;
use App\Models\NetworkFlowOperationRemittance;
use Carbon\Carbon;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class RemittanceForm extends ModalComponent
{
    use LivewireAlert;

    public $cart;
    public $networkFlowOperation;
    public $networkFlowOperationRemittance;
    public $remittedToName;
    public $remittedByName;

    protected function rules()
    {
        return [
            'networkFlowOperationRemittance.date' => ['bail', 'required', 'date'],
            'networkFlowOperationRemittance.remitted_to' => ['bail', 'required', 'exists:employees,id'],
            'networkFlowOperationRemittance.remitted_by' => ['bail', 'required', 'exists:employees,id'],
            'networkFlowOperationRemittance.payment_method' => ['bail', 'required'],
            'networkFlowOperationRemittance.amount' => ['bail', 'required', 'numeric', 'gt:0'],
            'networkFlowOperationRemittance.bank_name' => ['bail', 'nullable', 'required_if:networkFlowOperationRemittance.payment_method,' . PaymentType::CHECK],
            'networkFlowOperationRemittance.check_number' => ['bail', 'nullable', 'required_if:networkFlowOperationRemittance.payment_method,' . PaymentType::CHECK],
            'networkFlowOperationRemittance.check_date' => ['bail', 'nullable', 'date', 'required_if:networkFlowOperationRemittance.payment_method,' . PaymentType::CHECK],
            'networkFlowOperationRemittance.reference_number' => ['bail', 'nullable', 'required_if:networkFlowOperationRemittance.state,' . PaymentType::ONLINE],
        ];
    }

    public function updatedNetworkFlowOperationRemittancePaymentMethod()
    {
        $this->networkFlowOperationRemittance->bank_name = null;
        $this->networkFlowOperationRemittance->check_number = null;
        $this->networkFlowOperationRemittance->check_date = null;
        $this->networkFlowOperationRemittance->reference_number = null;
        $this->dispatchBrowserEvent('render-selects');
    }

    public function mount($networkFlowOperationId, $networkFlowOperationRemittanceId = null)
    {
        $this->networkFlowOperation = NetworkFlowOperation::find($networkFlowOperationId);
        $this->networkFlowOperationRemittance = NetworkFlowOperationRemittance::findOrNew($networkFlowOperationRemittanceId);
        $this->cart = Cart::find($this->networkFlowOperation->source_id);

        if ($this->networkFlowOperationRemittance->id) {
            $employeeRimittedTo = Employee::find($this->networkFlowOperationRemittance->remitted_to);
            $employeeRimittedBy = Employee::find($this->networkFlowOperationRemittance->remitted_by);
            $this->remittedToName = $employeeRimittedTo->full_name;
            $this->remittedByName = $employeeRimittedBy->full_name;
        }
    }

    public function save()
    {
        $this->validate();

        $this->networkFlowOperation->state = NetworkFlowOperationState::COMPLETED;
        $this->networkFlowOperation->user_id = auth()->user()->id;
        $this->networkFlowOperation->save();

        $this->networkFlowOperationRemittance->network_flow_operation_id = $this->networkFlowOperation->id;
        $this->networkFlowOperationRemittance->date = Carbon::parse($this->networkFlowOperationRemittance->date)->format('Y-m-d');
        $this->networkFlowOperationRemittance->check_date = Carbon::parse($this->networkFlowOperationRemittance->check_date)->format('Y-m-d');
        $this->networkFlowOperationRemittance->save();
        
        $nextNFO = NetworkFlowOperation::where('source_id', $this->cart->id)
        ->where('type', NetworkFlowOperationType::BANK_DEPOSIT)->first();

        if ($nextNFO->state != NetworkFlowOperationState::COMPLETED) {
            $this->cart->nfo_state = NetworkFlowOperationType::REMITTANCE;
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
        $paymentMethods = PaymentType::getValues();

        return view('livewire.network-flow-operations.network-flow-forms.remittance-form', 
            compact('paymentMethods'));
    }
}
