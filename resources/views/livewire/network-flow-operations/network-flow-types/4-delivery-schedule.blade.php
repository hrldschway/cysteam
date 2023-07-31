<div class="timeline-item">
    @php
        if ($cart->payment_type == App\Enums\CartPaymentType::CREDIT) {
            $aboveNFO = App\Models\NetworkFlowOperation::where('source_id', $cart->id)
                ->where('type', App\Enums\NetworkFlowOperationType::DUE_DATE)
                ->first();
        } else {
            $aboveNFO = App\Models\NetworkFlowOperation::where('source_id', $cart->id)
                ->where('type', App\Enums\NetworkFlowOperationType::CART)
                ->first();
        }
    @endphp
    @if (object_get($aboveNFO, 'state') == App\Enums\NetworkFlowOperationState::COMPLETED &&
            object_get($networkFlowOperation, 'state') == App\Enums\NetworkFlowOperationState::IN_PROGRESS)
        <div class="timeline-media cursor-pointer">
            <i class="flaticon2-hourglass-1 text-warning"></i>
        </div>
    @elseif (object_get($networkFlowOperation, 'state') == App\Enums\NetworkFlowOperationState::COMPLETED)
        <div class="timeline-media cursor-pointer">
            <i class="flaticon2-shield text-success"></i>
        </div>
    @elseif (object_get($aboveNFO, 'state') == App\Enums\NetworkFlowOperationState::IN_PROGRESS)
        <div class="timeline-media cursor-not-allowed">
            <i class="flaticon2-lock text-muted"></i>
        </div>
    @endif
    <div class="timeline-content">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div class="w-100 d-flex flex-col">
                <div class="w-100 d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center flex-nowrap">
                        <span class="text-dark-75 font-weight-bolder">
                            Delivery Schedule
                        </span>
                        @if ($cart->delivery_date)
                            <span class="text-muted mx-2">
                                &#x25CF;
                            </span>
                            <span class="text-dark-50 font-weight-bold">
                                {{ date('F j, Y', strtotime($cart->delivery_date)) }}
                            </span>
                        @endif
                    </div>
                    <div class="d-flex align-items-center">
                        @if ($cart->delivery_date)
                            <i wire:click="$emit('openModal', 'network-flow-operations.network-flow-forms.delivery-schedule-form', {{ json_encode(['cartId' => $cart->id, 'networkFlowOperationId' => $networkFlowOperation->id]) }})"
                                class="flaticon-edit text-warning cursor-pointer" data-title="Update delivery schedule"
                                data-toggle="tooltip"></i>
                        @else
                            @if (object_get($aboveNFO, 'state') == App\Enums\NetworkFlowOperationState::COMPLETED)
                                <button
                                    wire:click="$emit('openModal', 'network-flow-operations.network-flow-forms.delivery-schedule-form', {{ json_encode(['networkFlowOperationId' => $networkFlowOperation->id]) }})"
                                    data-title="Update delivery schedule" data-toggle="tooltip">
                                    <i class="flaticon-browser text-warning"></i>
                                </button>
                            @endif
                        @endif
                        <i wire:click.prevent="selectNfoId({{ $networkFlowOperation->id }})"
                            class="flaticon-comment text-primary cursor-pointer ml-3" data-title="Add files or comments"
                            data-toggle="tooltip"></i>
                    </div>
                </div>

                <div class="w-100 d-flex justify-content-end mt-5">
                    <div class="d-flex align-items-center">
                        <span class="text-dark-50 text-xs font-weight-bold mr-2">
                            Updated by:
                        </span>
                        @if ($networkFlowOperation->user)
                            <span class="text-dark-75 text-xs font-weight-bold">
                                {{ $networkFlowOperation->user }}
                            </span>
                        @else
                            <span class="text-dark-75 text-xs font-weight-bold">
                                <i class="la la-robot icon-lg"></i>
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
