<?php

namespace App\Http\Livewire\NetworkFlowOperations\NetworkFlowForms;

use App\Enums\NetworkFlowOperationState;
use App\Enums\NetworkFlowOperationType;
use App\Enums\NFOCollectionState;
use App\Enums\PaymentType;
use App\Models\Cart;
use App\Models\NetworkFlowOperation;
use App\Models\NetworkFlowOperationCollection;
use BenSampo\Enum\Rules\EnumValue;
use Carbon\Carbon;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class CollectionForm extends ModalComponent
{
    use LivewireAlert;

    public $cart;
    public $networkFlowOperation;
    public $networkFlowOperationCollection;
    public $selectedEmployeeName;

    protected function rules()
    {
        return [
            'networkFlowOperationCollection.state' => ['bail', 'required', new EnumValue(NFOCollectionState::class)],
            'networkFlowOperationCollection.date' => ['bail', 'required', 'date'],
            'networkFlowOperationCollection.employee_id' => ['bail', 'required', 'exists:employees,id'],
            'networkFlowOperationCollection.collected_from' => ['bail', 'nullable'],
            'networkFlowOperationCollection.payment_method' => ['bail', 'nullable', 'required_unless:networkFlowOperationCollection.state,' . NFOCollectionState::COLLECTION_FAILED],
            'networkFlowOperationCollection.amount' => [
                'bail', 'nullable', 'numeric', 'gt:0',
                'required_if:networkFlowOperationCollection.state,' . NFOCollectionState::COLLECTED_WITH_CASH,
                'required_if:networkFlowOperationCollection.state,' . NFOCollectionState::COLLECTED_WITH_CHECK,
            ],
            'networkFlowOperationCollection.bank_name' => ['bail', 'nullable', 'required_if:networkFlowOperationCollection.state,' . NFOCollectionState::COLLECTED_WITH_CHECK],
            'networkFlowOperationCollection.check_number' => ['bail', 'nullable', 'required_if:networkFlowOperationCollection.state,' . NFOCollectionState::COLLECTED_WITH_CHECK],
            'networkFlowOperationCollection.reference_number' => ['bail', 'nullable', 'required_if:networkFlowOperationCollection.state,' . NFOCollectionState::COLLECTED_WITH_ONLINE],
        ];
    }

    public function updatedNetworkFlowOperationCollectionState($value)
    {
        switch ($value) {
            case NFOCollectionState::COLLECTED_WITH_CASH:
                $this->networkFlowOperationCollection->payment_method = PaymentType::CASH;
                break;
            case NFOCollectionState::COLLECTED_WITH_CHECK:
                $this->networkFlowOperationCollection->payment_method = PaymentType::CHECK;
                break;
            case NFOCollectionState::COLLECTED_WITH_ONLINE:
                $this->networkFlowOperationCollection->payment_method = PaymentType::ONLINE;
                break;
            case NFOCollectionState::COLLECTION_FAILED:
                if ($this->networkFlowOperationCollection->employee_id) {
                    $this->selectedEmployeeName = $this->networkFlowOperationCollection->employee->full_name;
                }
                $this->networkFlowOperationCollection->payment_method = null;
                $this->networkFlowOperationCollection->collected_from = null;
                $this->networkFlowOperationCollection->amount = 0;
                $this->networkFlowOperationCollection->bank_name = null;
                $this->networkFlowOperationCollection->check_number = null;
                $this->networkFlowOperationCollection->reference_number = null;
                break;
        }
        if ($this->networkFlowOperationCollection->employee_id) {
            $this->selectedEmployeeName = $this->networkFlowOperationCollection->employee->full_name;
        }
        $this->networkFlowOperationCollection->amount = 0;
        $this->networkFlowOperationCollection->bank_name = null;
        $this->networkFlowOperationCollection->check_number = null;
        $this->networkFlowOperationCollection->reference_number = null;
        $this->dispatchBrowserEvent('render-selects');
    }

    public function mount($networkFlowOperationId, $networkFlowOperationCollectionId = null)
    {
        $this->networkFlowOperation = NetworkFlowOperation::find($networkFlowOperationId);
        $this->networkFlowOperationCollection = NetworkFlowOperationCollection::findOrNew($networkFlowOperationCollectionId);
        $this->cart = Cart::find($this->networkFlowOperation->source_id);

        if ($this->networkFlowOperationCollection->id) {
            $this->selectedEmployeeName = $this->networkFlowOperationCollection->employee->full_name;
        }
    }

    public function save()
    {
        $this->validate();

        $this->networkFlowOperation->state = NetworkFlowOperationState::COMPLETED;
        $this->networkFlowOperation->user_id = auth()->user()->id;
        $this->networkFlowOperation->save();

        $this->networkFlowOperationCollection->network_flow_operation_id = $this->networkFlowOperation->id;
        $this->networkFlowOperationCollection->date = Carbon::parse($this->networkFlowOperationCollection->date)->format('Y-m-d');
        $this->networkFlowOperationCollection->save();
        
        $nextNFO = NetworkFlowOperation::where('source_id', $this->cart->id)
        ->where('type', NetworkFlowOperationType::REMITTANCE)->first();

        if ($nextNFO->state != NetworkFlowOperationState::COMPLETED) {
            $this->cart->nfo_state = NetworkFlowOperationType::COLLECTION;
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
        $collectionStates = NFOCollectionState::getValues();
        $paymentMethods = PaymentType::getValues();

        return view('livewire.network-flow-operations.network-flow-forms.collection-form', 
            compact(
                'collectionStates',
                'paymentMethods'
            ));
    }
}
