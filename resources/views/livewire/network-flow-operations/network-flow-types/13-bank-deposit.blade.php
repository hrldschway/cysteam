<div class="timeline-item">
    @php
        $aboveNFO = App\Models\NetworkFlowOperation::where('source_id', $cart->id)
            ->where('type', App\Enums\NetworkFlowOperationType::REMITTANCE)->first();
    @endphp
    @if ($networkFlowOperation->state == App\Enums\NetworkFlowOperationState::IN_PROGRESS && $aboveNFO->state == App\Enums\NetworkFlowOperationState::COMPLETED)
        <div class="timeline-media cursor-pointer">
            <i class="flaticon2-hourglass-1 text-warning"></i>
        </div>
    @elseif ($networkFlowOperation->state == App\Enums\NetworkFlowOperationState::COMPLETED)
        <div class="timeline-media cursor-pointer">
            <i class="flaticon2-shield text-success"></i>
        </div>
    @elseif ($aboveNFO->state == App\Enums\NetworkFlowOperationState::IN_PROGRESS)
        <div class="timeline-media cursor-pointer" style="cursor: not-allowed">
            <i class="flaticon2-lock text-muted"></i>
        </div>
    @endif
    <div class="timeline-content">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div class="w-100 d-flex flex-col">
                <div class="w-100 d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <span class="text-dark-75 font-weight-bolder">Bank Deposit</span>
                        @if($networkFlowOperation->networkFlowOperationBankDeposit)
                            <span class="text-muted mx-2">&#x25CF;</span>
                            <span class="text-dark-50 font-weight-bold">{{ date('F j, Y', strtotime($networkFlowOperation->networkFlowOperationBankDeposit->date)) }}</span>
                        @endif
                    </div>
					@if($networkFlowOperation->networkFlowOperationBankDeposit)
						<i wire:click="$emit('openModal', 'network-flow-operations.network-flow-forms.bank-deposit-form', {{ json_encode(['networkFlowOperationId' => $networkFlowOperation->id, 'networkFlowOperationBankDepositId' => $networkFlowOperation->networkFlowOperationBankDeposit->id]) }})"
							class="la la-edit text-muted cursor-pointer" data-title="Update bank deposit" data-toggle="tooltip"></i>
                    @else
						<i wire:click="$emit('openModal', 'network-flow-operations.network-flow-forms.bank-deposit-form', {{ json_encode(['networkFlowOperationId' => $networkFlowOperation->id]) }})"
							class="flaticon-browser text-muted cursor-pointer" data-title="Update bank deposit" data-toggle="tooltip"></i>
					@endif
                </div>
                @if($networkFlowOperation->networkFlowOperationBankDeposit)
                    <div class="d-flex flex-col mt-4">
                        <div class="d-flex align-items-center">
                            <span class="text-dark-50 font-weight-bold mr-2">Depositted by:</span>
                            <span class="text-dark-75 font-weight-bold">
                                @php
                                    $remittedBy = App\Models\Employee::find($networkFlowOperation->networkFlowOperationBankDeposit->depositted_by);
                                @endphp
                                {{ $remittedBy->full_name }}
                            </span>
                        </div>
                        @if($networkFlowOperation->networkFlowOperationBankDeposit->bank_address)
                            <div class="d-flex align-items-center">
                                <span class="text-dark-50 font-weight-bold mr-2">Bank Address:</span>
                                <span class="text-dark-75 font-weight-bold">
                                    {{ $networkFlowOperation->networkFlowOperationBankDeposit->bank_address }}
                                </span>
                            </div>
                        @endif
                        @if($networkFlowOperation->user)
                            <div class="w-100 d-flex justify-content-end mt-5">
                                <div class="d-flex align-items-center">
                                    <span class="text-dark-50 text-xs font-weight-bold mr-2">Updated by:</span>
                                    <span class="text-dark-75 text-xs font-weight-bold">
                                        {{ $networkFlowOperation->user->name }}
                                    </span>
                                </div>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>