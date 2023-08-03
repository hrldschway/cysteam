<div class="timeline-item">
    @php
        $aboveNFO = App\Models\NetworkFlowOperation::where('source_id', $cart->id)
            ->where('type', App\Enums\NetworkFlowOperationType::CART)
            ->first();
        $collectionTransaction = App\Models\CollectionTransaction::where('source_id', $cart->id)
            ->where('source_type', get_class($cart))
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
    @endif
    <div class="timeline-content">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div class="w-100 d-flex flex-col">
                @if ($collectionTransaction)
                    <div class="w-100 d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center flex-nowrap">
                            <span class="text-dark-75 font-weight-bolder">
                                Due Date
                            </span>
                            @if ($collectionTransaction->due_date_at)
                                <span class="text-muted mx-2">
                                    &#x25CF;
                                </span>
                                <span class="text-dark-50 font-weight-bold">
                                    {{ date('F j, Y', strtotime($collectionTransaction->due_date_at)) }}
                                </span>
                            @endif
                        </div>
                        <div class="d-flex align-items-center">
                            @if ($collectionTransaction->due_date_at)
                                <i wire:click="$emit('openModal', 'network-flow-operations.network-flow-forms.due-date-form', {{ json_encode(['networkFlowOperationId' => $networkFlowOperation->id]) }})"
                                    class="flaticon-edit text-warning cursor-pointer" data-title="Update delivery date"
                                    data-toggle="tooltip"></i>
                            @else
                                @if (object_get($aboveNFO, 'state') == App\Enums\NetworkFlowOperationState::COMPLETED)
                                    <button
                                        wire:click="$emit('openModal', 'network-flow-operations.network-flow-forms.due-date-form', {{ json_encode(['networkFlowOperationId' => $networkFlowOperation->id]) }})"
                                        data-title="Update due date" data-toggle="tooltip">
                                        <i class="flaticon-browser text-warning"></i>
                                    </button>
                                @endif
                            @endif
                            <i wire:click.prevent="selectNfoId({{ $networkFlowOperation->id }})"
                                class="flaticon-comment text-primary cursor-pointer ml-3"
                                data-title="Add files or comments" data-toggle="tooltip"></i>
                        </div>
                    </div>
                @endif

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
