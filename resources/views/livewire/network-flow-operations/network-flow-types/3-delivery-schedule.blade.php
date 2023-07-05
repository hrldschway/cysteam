<div class="timeline-item">
    @if ($networkFlowOperation->state == 'In-progress')
        <div wire:click="$emit('openModal', 'network-flow-operations.network-flow-forms.delivery-schedule-form', {{ json_encode(['cartId' => $cart->id, 'networkFlowOperationId' => $networkFlowOperation->id]) }})" 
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
                    <div class="d-flex align-items-center flex-nowrap">
                        <span class="text-dark-75 font-weight-bolder">Delivery Schedule</span>
                        @if($cart->delivery_date)
                            <span class="text-muted mx-2">&#x25CF;</span>
                            <span class="text-dark-50 font-weight-bold">{{ date('F j, Y', strtotime($cart->delivery_date)) }}</span>
                        @endif
                    </div>
                    <i wire:click="$emit('openModal', 'network-flow-operations.network-flow-forms.delivery-schedule-form', {{ json_encode(['cartId' => $cart->id, 'networkFlowOperationId' => $networkFlowOperation->id]) }})" 
                        class="la la-edit text-muted cursor-pointer" data-title="Update delivery date" data-toggle="tooltip"></i>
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