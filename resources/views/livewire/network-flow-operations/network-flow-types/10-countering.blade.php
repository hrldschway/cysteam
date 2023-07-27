<div class="timeline-item">
    @php
        $aboveNFO = App\Models\NetworkFlowOperation::where('source_id', $cart->id)
            ->where('type', App\Enums\NetworkFlowOperationType::SALES_RETURN)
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
                        <span class="text-dark-75 font-weight-bolder">Countering</span>
                        @if ($networkFlowOperation->networkFlowOperationCounter)
                            <span class="text-muted mx-2">&#x25CF;</span>
                            <span
                                class="text-dark-50 font-weight-bold">{{ date('F j, Y', strtotime($networkFlowOperation->networkFlowOperationCounter->date)) }}</span>
                        @endif
                    </div>
                    <div class="d-flex align-items-center">
                        @if (
                            $networkFlowOperation->networkFlowOperationGeneric &&
                                $networkFlowOperation->state == App\Enums\NetworkFlowOperationState::COMPLETED)
                            <i wire:click="$emit('openModal', 'network-flow-operations.network-flow-forms.countering-form', {{ json_encode(['networkFlowOperationId' => $networkFlowOperation->id, 'networkFlowOperationCounteringId' => $networkFlowOperation->networkFlowOperationCountering->id]) }})"
                                class="flaticon-edit text-warning cursor-pointer" data-title="Update countering"
                                data-toggle="tooltip"></i>
                        @endif
                        @if (
                            !$networkFlowOperation->networkFlowOperationGeneric &&
                                $networkFlowOperation->state == App\Enums\NetworkFlowOperationState::COMPLETED)
                            <i wire:click="$emit('openModal', 'network-flow-operations.network-flow-forms.countering-form', {{ json_encode(['networkFlowOperationId' => $networkFlowOperation->id]) }})"
                                class="flaticon-edit text-warning cursor-pointer" data-title="Update countering"
                                data-toggle="tooltip"></i>
                        @endif
                        @if (object_get($aboveNFO, 'state') == App\Enums\NetworkFlowOperationState::COMPLETED &&
                                $networkFlowOperation->state != App\Enums\NetworkFlowOperationState::COMPLETED)
                            <button
                                wire:click="$emit('openModal', 'network-flow-operations.network-flow-forms.countering-form', {{ json_encode(['networkFlowOperationId' => $networkFlowOperation->id]) }})"
                                data-title="Update countering" data-toggle="tooltip">
                                <i class="flaticon-browser text-warning"></i>
                            </button>
                        @endif
                        <i wire:click.prevent="selectNfoId({{ $networkFlowOperation->id }})"
                            class="flaticon-comment text-primary cursor-pointer ml-3" data-title="Add files or comments"
                            data-toggle="tooltip"></i>
                    </div>
                </div>
                @if ($networkFlowOperation->networkFlowOperationCounter)
                    <div class="d-flex flex-col mt-4">
                        @if ($networkFlowOperation->networkFlowOperationCounter->office)
                            <div class="d-flex align-items-center">
                                <span class="text-dark-50 font-weight-bold mr-2">Office:</span>
                                <span class="text-dark-75 font-weight-bold">
                                    {{ $networkFlowOperation->networkFlowOperationCounter->office }}
                                </span>
                            </div>
                        @endif
                        <div class="d-flex align-items-center">
                            <span class="text-dark-50 font-weight-bold mr-2">Employee:</span>
                            <span class="text-dark-75 font-weight-bold">
                                {{ $networkFlowOperation->networkFlowOperationCounter->employee->full_name }}
                            </span>
                        </div>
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
