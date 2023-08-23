<div class="timeline-item">
    @if ($networkFlowOperation->state == App\Enums\NetworkFlowOperationState::IN_PROGRESS)
        <div class="timeline-media cursor-pointer">
            <i class="flaticon2-hourglass-1 text-warning"></i>
        </div>
    @elseif ($networkFlowOperation->state == App\Enums\NetworkFlowOperationState::COMPLETED)
        <div class="timeline-media cursor-pointer">
            <i class="flaticon2-shield text-success"></i>
        </div>
    @endif
    <div class="timeline-content">
        <div class="d-flex flex-col mb-3">
            <div class="d-flex flex-col">
                <div class="d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <span class="text-dark-75 font-weight-bolder">
                            Cart
                        </span>
                        <span class="text-muted mx-2">
                            &#x25CF;
                        </span>
                        <span class="text-dark-50 font-weight-bold">
                            {{ date('F j, Y', strtotime($cart->created_at)) }}
                        </span>
                    </div>
                    <div wire:ignore>
                        <button wire:click="selectNfoId({{ $networkFlowOperation->id }})">
                            <i class="flaticon-comment text-primary cursor-pointer ml-3"
                                data-title="Add files or comments" data-toggle="tooltip"></i>
                        </button>
                    </div>
                </div>
            </div>
            <div class="d-flex flex-col mt-4">
                <div class="d-flex align-items-center">
                    <span class="text-dark-50 font-weight-bold mr-2">
                        Mode of Payment:
                    </span>
                    <span class="text-dark-75 font-weight-bold">
                        {{ $cart->payment_type }}
                    </span>
                </div>
                @if ($cart->si_number)
                    <div class="d-flex align-items-center">
                        <span class="text-dark-50 font-weight-bold mr-2">
                            SI:
                        </span>
                        <span class="text-dark-75 font-weight-bold">
                            #{{ $cart->si_number }}
                        </span>
                    </div>
                @elseif ($cart->dr_number)
                    <div class="d-flex align-items-center">
                        <span class="text-dark-50 font-weight-bold mr-2">
                            DR:
                        </span>
                        <span class="text-dark-75 font-weight-bold">
                            #{{ $cart->dr_number }}
                        </span>
                    </div>
                @else
                    <div class="d-flex align-items-center">
                        <span class="text-dark-50 font-weight-bold mr-2">
                            Reference Number:
                        </span>
                        <span class="text-dark-75 font-weight-bold">
                            #{{ $cart->reference_number }}
                        </span>
                    </div>
                @endif
                <div class="d-flex align-items-center">
                    <span class="text-dark-50 font-weight-bold mr-2">
                        Total Sales:
                    </span>
                    <span class="text-dark-75 font-weight-bold">
                        @money($cart->total_sales ?? 0, 'PHP')
                    </span>
                </div>
                <div class="d-flex">
                    <a href="{{ route('reports.receiptDetail', $cart->id) }}" target="_blank"
                        class="btn btn-text-success border-0 font-weight-bold p-0">
                        View Receipt
                    </a>
                </div>
                <div class="w-100 d-flex justify-content-end mt-5">
                    <div class="d-flex align-items-center">
                        <span class="text-dark-50 text-xs font-weight-bold mr-2">
                            Updated by:
                        </span>
                        <span class="text-dark-75 text-xs font-weight-bold">
                            <i class="la la-robot icon-lg"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
