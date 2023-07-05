<div class="timeline-item">
    @if ($networkFlowOperation->state == 'In-progress')
        <div wire:click="$emit('openModal', 'network-flow-operations.network-flow-forms.pick-up-form', {{ json_encode(['networkFlowOperationId' => $networkFlowOperation->id]) }})" 
            class="timeline-media cursor-pointer">
            <i class="flaticon2-hourglass-1 text-warning"></i>
        </div>
    @elseif ($networkFlowOperation->state == 'Completed')
        <div class="timeline-media cursor-pointer">
            <i class="flaticon2-shield text-success"></i>
        </div>
    @endif
    <div class="timeline-content">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div class="w-100 d-flex flex-col">
                <div class="w-100 d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <span class="text-dark-75 font-weight-bolder">Pick Up</span>
                        @if($networkFlowOperation->networkFlowOperationDelivery)
                            <span class="text-muted mx-2">&#x25CF;</span>
                            <span class="text-dark-50 font-weight-bold">{{ date('F j, Y', strtotime($networkFlowOperation->networkFlowOperationDelivery->date)) }}</span>
                        @endif
                    </div>
                    @if($networkFlowOperation->networkFlowOperationDelivery)
                        <i wire:click="$emit('openModal', 'network-flow-operations.network-flow-forms.pick-up-form', {{ json_encode(['networkFlowOperationId' => $networkFlowOperation->id, 'networkFlowOperationDeliveryId' => $networkFlowOperation->networkFlowOperationDelivery->id]) }})"
                            class="la la-edit text-muted cursor-pointer" data-title="Update pick up" data-toggle="tooltip"></i>
                    @endif
                </div>
                <div class="d-flex flex-col mt-4">
                    <div class="d-flex align-items-center">
                        <span class="text-dark-50 font-weight-bold mr-2">Received By:</span>
                        <span class="text-dark-75 font-weight-bold">
                            @if($networkFlowOperation->networkFlowOperationDelivery)
								{{ $networkFlowOperation->networkFlowOperationDelivery->received_by }}
							@endif
                        </span>
                    </div>
                    <div class="d-flex align-items-center">
                        <span class="text-dark-50 font-weight-bold mr-2">Plate Number:</span>
                        <span class="text-dark-75 font-weight-bold">
							@if($networkFlowOperation->networkFlowOperationDelivery)
                            	{{ $networkFlowOperation->networkFlowOperationDelivery->plate_number }}
							@endif
                        </span>
                    </div>
                    <div class="d-flex align-items-center">
                        <span class="text-dark-50 font-weight-bold mr-2">Driver:</span>
                        <span class="text-dark-75 font-weight-bold">
							@if($networkFlowOperation->networkFlowOperationDelivery)
                            	{{ $networkFlowOperation->networkFlowOperationDelivery->driver }}
							@endif
                        </span>
                    </div>
                    @if($networkFlowOperation->user)
                        <div class="d-flex align-items-center">
                            <span class="text-dark-50 font-weight-bold mr-2">Updated by:</span>
                            <span class="text-dark-75 font-weight-bold">
                                {{ $networkFlowOperation->user->name }}
                            </span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>