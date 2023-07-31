<?php

namespace App\Http\Livewire\NetworkFlowOperations\NetworkFlowForms;

use App\Enums\NetworkFlowOperationState;
use App\Enums\NetworkFlowOperationType;
use App\Models\Cart;
use App\Models\Employee;
use App\Models\NetworkFlowOperation;
use App\Models\NetworkFlowOperationBankDeposit;
use Carbon\Carbon;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class BankDepositForm extends ModalComponent
{
    use LivewireAlert;

    public $cart;
    public $networkFlowOperation;
    public $networkFlowOperationBankDeposit;
    public $deposittedByName;

    protected function rules()
    {
        return [
            'networkFlowOperationBankDeposit.date' => ['bail', 'required', 'date'],
            'networkFlowOperationBankDeposit.depositted_by' => ['bail', 'required', 'exists:employees,id'],
            'networkFlowOperationBankDeposit.bank_address' => ['bail', 'nullable'],
        ];
    }

    public function mount($networkFlowOperationId, $networkFlowOperationBankDepositId = null)
    {
        $this->networkFlowOperation = NetworkFlowOperation::find($networkFlowOperationId);
        $this->networkFlowOperationBankDeposit = NetworkFlowOperationBankDeposit::findOrNew($networkFlowOperationBankDepositId);
        $this->cart = Cart::find($this->networkFlowOperation->source_id);

        if ($this->networkFlowOperationBankDeposit->id) {
            $employeeDeposittedBy = Employee::find($this->networkFlowOperationBankDeposit->depositted_by);
            $this->deposittedByName = $employeeDeposittedBy->full_name;
            $this->networkFlowOperationBankDeposit->date = Carbon::parse($this->networkFlowOperationBankDeposit->date)->format('F j, Y');
        }
    }

    public function save()
    {
        $this->validate();

        $this->networkFlowOperation->state = NetworkFlowOperationState::COMPLETED;
        $this->networkFlowOperation->user_id = auth()->user()->id;
        $this->networkFlowOperation->save();

        $this->networkFlowOperationBankDeposit->network_flow_operation_id = $this->networkFlowOperation->id;
        $this->networkFlowOperationBankDeposit->date = Carbon::parse($this->networkFlowOperationBankDeposit->date)->format('Y-m-d');
        $this->networkFlowOperationBankDeposit->save();
        
        $nextNFO = NetworkFlowOperation::where('source_id', $this->cart->id)
        ->where('type', NetworkFlowOperationType::MATCH_POINT_VERIFICATION)->first();

        if ($nextNFO->state != NetworkFlowOperationState::COMPLETED) {
            $this->cart->nfo_state = NetworkFlowOperationType::BANK_DEPOSIT;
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
        return view('livewire.network-flow-operations.network-flow-forms.bank-deposit-form');
    }
}
