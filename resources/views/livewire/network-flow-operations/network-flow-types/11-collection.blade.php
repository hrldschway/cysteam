<div class="timeline-item">
    @php
        $aboveNFO = App\Models\NetworkFlowOperation::where('source_id', $cart->id)
            ->where('type', App\Enums\NetworkFlowOperationType::COUNTERING)
            ->first();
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
                        <span class="text-dark-75 font-weight-bolder">Collection</span>
                        @if ($networkFlowOperation->networkFlowOperationCollection)
                            <span class="text-muted mx-2">&#x25CF;</span>
                            <span
                                class="text-dark-50 font-weight-bold">{{ date('F j, Y', strtotime($networkFlowOperation->networkFlowOperationCollection->date)) }}</span>
                        @endif
                    </div>
                    <div class="d-flex align-items-center">
                        @if ($networkFlowOperation->networkFlowOperationCollection)
                            <i wire:click="$emit('openModal', 'network-flow-operations.network-flow-forms.collection-form', {{ json_encode(['networkFlowOperationId' => $networkFlowOperation->id, 'networkFlowOperationCollectionId' => $networkFlowOperation->networkFlowOperationCollection->id]) }})"
                                class="flaticon-edit text-warning cursor-pointer" data-title="Update collection"
                                data-toggle="tooltip"></i>
                        @else
                            @if (object_get($aboveNFO, 'state') == App\Enums\NetworkFlowOperationState::COMPLETED)
                                <button
                                    wire:click="$emit('openModal', 'network-flow-operations.network-flow-forms.collection-form', {{ json_encode(['networkFlowOperationId' => $networkFlowOperation->id]) }})"
                                    data-title="Update collection" data-toggle="tooltip">
                                    <i class="flaticon-browser text-warning"></i>
                                </button>
                            @endif
                        @endif
                        <i wire:click.prevent="selectNfoId({{ $networkFlowOperation->id }})"
                            class="flaticon-comment text-primary cursor-pointer ml-3" data-title="Add files or comments"
                            data-toggle="tooltip"></i>
                    </div>
                </div>
                @if ($networkFlowOperation->networkFlowOperationCollection)
                    <div class="d-flex flex-col mt-4">
                        <div class="d-flex align-items-center">
                            <span class="text-dark-50 font-weight-bold mr-2">State:</span>
                            <span class="text-dark-75 font-weight-bold">
                                {{ $networkFlowOperation->networkFlowOperationCollection->state }}
                            </span>
                        </div>
                        <div class="d-flex align-items-center">
                            <span class="text-dark-50 font-weight-bold mr-2">Employee:</span>
                            <span class="text-dark-75 font-weight-bold">
                                {{ $networkFlowOperation->networkFlowOperationCollection->employee->full_name }}
                            </span>
                        </div>
                        @if ($networkFlowOperation->networkFlowOperationCollection->collected_from)
                            <div class="d-flex align-items-center">
                                <span class="text-dark-50 font-weight-bold mr-2">Collected from:</span>
                                <span class="text-dark-75 font-weight-bold">
                                    {{ $networkFlowOperation->networkFlowOperationCollection->collected_from }}
                                </span>
                            </div>
                        @endif
                        @if ($networkFlowOperation->networkFlowOperationCollection->payment_method)
                            <div class="d-flex align-items-center">
                                <span class="text-dark-50 font-weight-bold mr-2">Payment Method:</span>
                                <span class="text-dark-75 font-weight-bold">
                                    {{ $networkFlowOperation->networkFlowOperationCollection->payment_method }}
                                </span>
                            </div>
                        @endif
                        @if ($networkFlowOperation->networkFlowOperationCollection->amount != 0)
                            <div class="d-flex align-items-center">
                                <span class="text-dark-50 font-weight-bold mr-2">Amount:</span>
                                <span class="text-dark-75 font-weight-bold">
                                    @money($networkFlowOperation->networkFlowOperationCollection->amount, 'PHP')
                                </span>
                            </div>
                        @endif
                        @if ($networkFlowOperation->networkFlowOperationCollection->bank_name)
                            <div class="d-flex align-items-center">
                                <span class="text-dark-50 font-weight-bold mr-2">Bank Name:</span>
                                <span class="text-dark-75 font-weight-bold">
                                    {{ $networkFlowOperation->networkFlowOperationCollection->bank_name }}
                                </span>
                            </div>
                        @endif
                        @if ($networkFlowOperation->networkFlowOperationCollection->check_number)
                            <div class="d-flex align-items-center">
                                <span class="text-dark-50 font-weight-bold mr-2">Check Number:</span>
                                <span class="text-dark-75 font-weight-bold">
                                    {{ $networkFlowOperation->networkFlowOperationCollection->check_number }}
                                </span>
                            </div>
                        @endif
                        @if ($networkFlowOperation->networkFlowOperationCollection->reference_number)
                            <div class="d-flex align-items-center">
                                <span class="text-dark-50 font-weight-bold mr-2">Reference Number:</span>
                                <span class="text-dark-75 font-weight-bold">
                                    {{ $networkFlowOperation->networkFlowOperationCollection->reference_number }}
                                </span>
                            </div>
                        @endif
                        @if ($networkFlowOperation->user)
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
