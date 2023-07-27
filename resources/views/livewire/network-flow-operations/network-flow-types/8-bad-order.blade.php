<div class="timeline-item">
    @php
        $aboveNFO = App\Models\NetworkFlowOperation::where('source_id', $cart->id)
            ->where('type', App\Enums\NetworkFlowOperationType::DELIVERED)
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
                    <div class="d-flex align-items-center flex-nowrap">
                        <span class="text-dark-75 font-weight-bolder">
                            Bad Order
                        </span>
                        @if (
                            $networkFlowOperation->networkFlowOperationGeneric &&
                                $networkFlowOperation->networkFlowOperationGeneric->date &&
                                $networkFlowOperation->networkFlowOperationGeneric->type == 'Bad Order')
                            <span class="text-muted mx-2">
                                &#x25CF;
                            </span>
                            <span class="text-dark-50 font-weight-bold">
                                {{ date('F j, Y', strtotime($networkFlowOperation->networkFlowOperationGeneric->date)) }}
                            </span>
                        @endif
                    </div>
                    <div class="d-flex align-items-center">
                        @if (
                            $networkFlowOperation->networkFlowOperationGeneric &&
                                $networkFlowOperation->state == App\Enums\NetworkFlowOperationState::COMPLETED)
                            <i wire:click="$emit('openModal', 'network-flow-operations.network-flow-forms.bad-order-form', {{ json_encode(['networkFlowOperationId' => $networkFlowOperation->id, 'networkFlowOperationGenericId' => $networkFlowOperation->networkFlowOperationGeneric->id]) }})"
                                class="flaticon-edit text-warning cursor-pointer" data-title="Update bad order"
                                data-toggle="tooltip"></i>
                        @endif
                        @if (
                            !$networkFlowOperation->networkFlowOperationGeneric &&
                                $networkFlowOperation->state == App\Enums\NetworkFlowOperationState::COMPLETED)
                            <i wire:click="$emit('openModal', 'network-flow-operations.network-flow-forms.bad-order-form', {{ json_encode(['networkFlowOperationId' => $networkFlowOperation->id]) }})"
                                class="flaticon-edit text-warning cursor-pointer" data-title="Update bad order"
                                data-toggle="tooltip"></i>
                        @endif
                        @if (object_get($aboveNFO, 'state') == App\Enums\NetworkFlowOperationState::COMPLETED &&
                                $networkFlowOperation->state != App\Enums\NetworkFlowOperationState::COMPLETED)
                            <button
                                wire:click="$emit('openModal', 'network-flow-operations.network-flow-forms.bad-order-form', {{ json_encode(['networkFlowOperationId' => $networkFlowOperation->id]) }})"
                                data-title="Update bad order" data-toggle="tooltip">
                                <i class="flaticon-browser text-warning"></i>
                            </button>
                        @endif
                        <i wire:click.prevent="selectNfoId({{ $networkFlowOperation->id }})"
                            class="flaticon-comment text-primary cursor-pointer ml-3" data-title="Add files or comments"
                            data-toggle="tooltip"></i>
                    </div>
                </div>
                @if ($networkFlowOperation->networkFlowOperationGeneric)
                    @php
                        $badOrder = App\Models\BadOrder::find($networkFlowOperation->networkFlowOperationGeneric->source_id);
                    @endphp
                    <div class="d-flex flex-col mt-4">
                        @if ($badOrder)
                            <div class="d-flex align-items-center">
                                <span class="text-dark-50 font-weight-bold mr-2">
                                    Reference Number:
                                </span>
                                <span class="text-dark-75 font-weight-bold">
                                    #{{ $badOrder->reference_number }}
                                </span>
                            </div>
                            <div class="d-flex align-items-center">
                                <span class="text-dark-50 font-weight-bold mr-2">
                                    Amount:
                                </span>
                                <span class="text-dark-75 font-weight-bold">
                                    @money($badOrder->amount ?? 0, 'PHP')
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
