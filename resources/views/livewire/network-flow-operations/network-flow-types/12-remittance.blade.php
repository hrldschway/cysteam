<div class="timeline-item">
    @php
        if ($cart->payment_type == App\Enums\CartPaymentType::CREDIT) {
            $aboveNFO = App\Models\NetworkFlowOperation::where('source_id', $cart->id)
                ->where('type', App\Enums\NetworkFlowOperationType::COLLECTION)
                ->first();
        } else {
            $aboveNFO = App\Models\NetworkFlowOperation::where('source_id', $cart->id)
                ->where('type', App\Enums\NetworkFlowOperationType::SALES_RETURN)
                ->first();
        }
    @endphp
    @if (object_get($aboveNFO, 'state') == App\Enums\NetworkFlowOperationState::COMPLETED &&
            $networkFlowOperation->state == App\Enums\NetworkFlowOperationState::IN_PROGRESS)
        <div class="timeline-media cursor-pointer">
            <i class="flaticon2-hourglass-1 text-warning"></i>
        </div>
    @elseif ($networkFlowOperation->state == App\Enums\NetworkFlowOperationState::COMPLETED)
        <div class="timeline-media cursor-pointer">
            <i class="flaticon2-shield text-success"></i>
        </div>
    @elseif (object_get($aboveNFO, 'state') == App\Enums\NetworkFlowOperationState::IN_PROGRESS)
        <div class="timeline-media cursor-pointer" style="cursor: not-allowed">
            <i class="flaticon2-lock text-muted"></i>
        </div>
    @endif
    <div class="timeline-content">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div class="w-100 d-flex flex-col">
                <div class="w-100 d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <span class="text-dark-75 font-weight-bolder">Remittance</span>
                        @if ($networkFlowOperation->networkFlowOperationRemittance)
                            <span class="text-muted mx-2">
                                &#x25CF;
                            </span>
                            <span class="text-dark-50 font-weight-bold">
                                {{ date('F j, Y', strtotime($networkFlowOperation->networkFlowOperationRemittance->date)) }}
                            </span>
                        @endif
                    </div>
                    <div class="d-flex align-items-center">
                        @if ($networkFlowOperation->networkFlowOperationRemittance)
                            <i wire:click="$emit('openModal', 'network-flow-operations.network-flow-forms.remittance-form', {{ json_encode(['networkFlowOperationId' => $networkFlowOperation->id, 'networkFlowOperationRemittanceId' => $networkFlowOperation->networkFlowOperationRemittance->id]) }})"
                                class="flaticon-edit text-warning cursor-pointer" data-title="Update remittance"
                                data-toggle="tooltip"></i>
                        @else
                            @if (object_get($aboveNFO, 'state') == App\Enums\NetworkFlowOperationState::COMPLETED)
                                <button
                                    wire:click="$emit('openModal', 'network-flow-operations.network-flow-forms.remittance-form', {{ json_encode(['networkFlowOperationId' => $networkFlowOperation->id]) }})"
                                    data-title="Update remittance" data-toggle="tooltip">
                                    <i class="flaticon-browser text-warning"></i>
                                </button>
                            @endif
                        @endif
                        <i wire:click.prevent="selectNfoId({{ $networkFlowOperation->id }})"
                            class="flaticon-comment text-primary cursor-pointer ml-3" data-title="Add files or comments"
                            data-toggle="tooltip"></i>
                    </div>
                </div>
                @if ($networkFlowOperation->networkFlowOperationRemittance)
                    <div class="d-flex flex-col mt-4">
                        <div class="d-flex align-items-center">
                            <span class="text-dark-50 font-weight-bold mr-2">Remitted to:</span>
                            <span class="text-dark-75 font-weight-bold">
                                @php
                                    $remittedTo = App\Models\Employee::find($networkFlowOperation->networkFlowOperationRemittance->remitted_to);
                                @endphp
                                {{ $remittedTo->full_name }}
                            </span>
                        </div>
                        <div class="d-flex align-items-center">
                            <span class="text-dark-50 font-weight-bold mr-2">
                                Remitted by:
                            </span>
                            <span class="text-dark-75 font-weight-bold">
                                @php
                                    $remittedBy = App\Models\Employee::find($networkFlowOperation->networkFlowOperationRemittance->remitted_by);
                                @endphp
                                {{ $remittedBy->full_name }}
                            </span>
                        </div>
                        <div class="d-flex align-items-center">
                            <span class="text-dark-50 font-weight-bold mr-2">
                                Payment Method:
                            </span>
                            <span class="text-dark-75 font-weight-bold">
                                {{ $networkFlowOperation->networkFlowOperationRemittance->payment_method }}
                            </span>
                        </div>
                        @if ($networkFlowOperation->networkFlowOperationRemittance->amount != 0)
                            <div class="d-flex align-items-center">
                                <span class="text-dark-50 font-weight-bold mr-2">
                                    Amount:
                                </span>
                                <span class="text-dark-75 font-weight-bold">
                                    @money($networkFlowOperation->networkFlowOperationRemittance->amount, 'PHP')
                                </span>
                            </div>
                        @endif
                        @if ($networkFlowOperation->networkFlowOperationRemittance->bank_name)
                            <div class="d-flex align-items-center">
                                <span class="text-dark-50 font-weight-bold mr-2">
                                    Bank Name:
                                </span>
                                <span class="text-dark-75 font-weight-bold">
                                    {{ $networkFlowOperation->networkFlowOperationRemittance->bank_name }}
                                </span>
                            </div>
                        @endif
                        @if ($networkFlowOperation->networkFlowOperationRemittance->check_number)
                            <div class="d-flex align-items-center">
                                <span class="text-dark-50 font-weight-bold mr-2">
                                    Check Number:
                                </span>
                                <span class="text-dark-75 font-weight-bold">
                                    {{ $networkFlowOperation->networkFlowOperationRemittance->check_number }}
                                </span>
                            </div>
                        @endif
                        @if ($networkFlowOperation->networkFlowOperationRemittance->check_date)
                            <div class="d-flex align-items-center">
                                <span class="text-dark-50 font-weight-bold mr-2">
                                    Check Date:
                                </span>
                                <span class="text-dark-75 font-weight-bold">
                                    {{ date('F j, Y', strtotime($networkFlowOperation->networkFlowOperationRemittance->check_date)) }}
                                </span>
                            </div>
                        @endif
                        @if ($networkFlowOperation->networkFlowOperationRemittance->reference_number)
                            <div class="d-flex align-items-center">
                                <span class="text-dark-50 font-weight-bold mr-2">
                                    Reference Number:
                                </span>
                                <span class="text-dark-75 font-weight-bold">
                                    {{ $networkFlowOperation->networkFlowOperationRemittance->reference_number }}
                                </span>
                            </div>
                        @endif
                        @if ($networkFlowOperation->user)
                            <div class="w-100 d-flex justify-content-end mt-5">
                                <div class="d-flex align-items-center">
                                    <span class="text-dark-50 text-xs font-weight-bold mr-2">
                                        Updated by:
                                    </span>
                                    <span class="text-dark-75 text-xs font-weight-bold">
                                        {{ $networkFlowOperation->user }}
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
