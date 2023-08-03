<?php

namespace App\Http\Livewire\NetworkFlowOperations\NetworkFlowForms;

use App\Enums\NetworkFlowOperationState;
use App\Enums\NetworkFlowOperationType;
use App\Models\BankTransaction;
use App\Models\Cart;
use App\Models\NetworkFlowOperation;
use App\Models\NetworkFlowOperationVerification;
use App\Models\SystemBankTransaction;
use Jantinnerezo\LivewireAlert\LivewireAlert;
use LivewireUI\Modal\ModalComponent;

class VerificationForm extends ModalComponent
{
    use LivewireAlert;

    public $networkFlowOperation;
    public $bankTransactionId;

    protected function rules()
    {
        return [
            'bankTransactionId' => ['bail', 'required', 'exists:bank_transactions,id']
        ];
    }

    public function mount($networkFlowOperationId)
    {
        $this->networkFlowOperation = NetworkFlowOperation::find($networkFlowOperationId);
    }

    public function save()
    {
        $this->validate();

        $networkFlowOperationVerification = new NetworkFlowOperationVerification();
        $networkFlowOperationVerification->network_flow_operation_id = $this->networkFlowOperation->id;
        $networkFlowOperationVerification->bank_transaction_id = $this->bankTransactionId;
        $networkFlowOperationVerification->save();

        $this->networkFlowOperation->state = NetworkFlowOperationState::COMPLETED;
        $this->networkFlowOperation->user_id = auth()->user()->id;
        $this->networkFlowOperation->save();

        $cart = Cart::find($this->networkFlowOperation->source_id);
        $cart->nfo_state = NetworkFlowOperationType::MATCH_POINT_VERIFICATION;
        $cart->save();

        $bankTransction = BankTransaction::find($this->bankTransactionId);
        $bankTransction->source_amount = $cart->total_sales;
        $bankTransction->save();

        $systemBankTransaction = new SystemBankTransaction();
        $systemBankTransaction->bank_transaction_id = $this->bankTransactionId;
        $systemBankTransaction->source_id = $cart->id;
        $systemBankTransaction->source_type = get_class($cart);
        $systemBankTransaction->total = $cart->total_sales;
        $systemBankTransaction->user_id = auth()->user()->id;
        $systemBankTransaction->save();
        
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
        return view('livewire.network-flow-operations.network-flow-forms.verification-form');
    }
}
