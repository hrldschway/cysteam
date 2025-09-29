<div>
    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Purchase Request Info
                </h3>
            </div>
            <div class="card-toolbar">
                @if($purchaseRequest->state == App\Enums\PurchaseRequestState::REVIEW() && (auth()->user()->hasAnyRole(['Super Admin', 'Approver'])))
                    <button wire:click="$emit('openModal', 'purchase-requests.rejection-comment', {{ json_encode(['purchaseRequestId' => $purchaseRequest->id]) }})" class="btn btn-sm btn-danger mr-3">
                        <i class="la la-remove"></i> Reject
                    </button>
    
                    <button wire:click="approve" class="btn btn-sm btn-success" wire:loading.attr="disabled" wire:target="save">
                        <div class="d-flex align-items-center">
                            <span wire:loading wire:target="approve" class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>
                            <span wire:loading wire:target="approve">Approving...</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <i wire:loading.remove wire:target="approve" class="la la-check"></i>
                            <span wire:loading.remove wire:target="approve">Approve</span>
                        </div>
                    </button>
                @endif
    
                @if(($purchaseRequest->state == App\Enums\PurchaseRequestState::IN_PROGRESS() 
                    || $purchaseRequest->state == App\Enums\PurchaseRequestState::REJECTED()) 
                    && $purchaseRequest->purchaseRequestItems->isNotEmpty())
                    <button wire:click="review" class="btn btn-sm btn-success" wire:loading.attr="disabled" wire:target="save">
                        <div class="d-flex align-items-center">
                            <span wire:loading wire:target="review" class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>
                            <span wire:loading wire:target="review">Saving...</span>
                        </div>
                        <div class="d-flex align-items-center">
                            <i wire:loading.remove wire:target="review" class="la la-check"></i>
                            <span wire:loading.remove wire:target="review">Ready for Review</span>
                        </div>
                    </button>
                @endif
                @if($purchaseRequest->state == App\Enums\PurchaseRequestState::APPROVED())
                    <span class="label label-light-primary label-inline font-weight-bolder">
                       <i class="la la-check text-sm text-primary mr-1"></i> 
                       APPROVED
                    </span>
                @endif
                @if($purchaseRequest->purchaseOrders->isNotEmpty())
                    <a href="{{ route('purchaseOrders.show', $purchaseRequest->purchaseOrders->first()->id) }}" class="btn btn-sm btn-primary ml-3">
                        View Purchase Order
                    </a>
                @endif
            </div>
        </div>
        <div class="card-body pt-0">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-sm-12">
                        <table
                            class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                            <tbody>
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Purchase Request No.</span>
                                    </td>
                                    <td>
                                        {{ $purchaseRequest->name }}
                                    </td>
                                    <td></td>
                                </tr>
                                
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Description</span>
                                    </td>
                                    <td>
                                        {{ $purchaseRequest->description }}
                                    </td>
                                    <td></td>
                                </tr>
                                
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Gross Amount</span>
                                    </td>
                                    <td>
                                        @money($purchaseRequest->total_amount ?? 0, 'PHP')
                                    </td>
                                    <td></td>
                                </tr>
                                
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Date Created</span>
                                    </td>
                                    <td>
                                        {{ date('F j, Y H:i:s A', strtotime($purchaseRequest->created_at)) }}
                                    </td>
                                    <td></td>
                                </tr>
                                
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Date Updated</span>
                                    </td>
                                    <td>
                                        {{ date('F j, Y H:i:s A', strtotime($purchaseRequest->updated_at)) }}
                                    </td>
                                    <td></td>
                                </tr>
                                
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> State</span>
                                    </td>
                                    <td>
                                        {{ $purchaseRequest->state }}
                                    </td>
                                    <td></td>
                                </tr>
                                
                                @if ($purchaseRequest->supplier)
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Supplier</span>
                                        </td>
                                        <td>
                                            <a href="{{ route('suppliers.show', $purchaseRequest->supplier->id) }}">
                                                {{ $purchaseRequest->supplier->name }}
                                            </a>
                                        </td>
                                        <td></td>
                                    </tr>
                                @endif

                                @if ($purchaseRequest->purchasePlannings->isNotEmpty())
                                    @php
                                        $purchasePlanning = $purchaseRequest->purchasePlannings()->first();
                                    @endphp
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Purchase Planning</span>
                                        </td>
                                        <td>
                                            <a href="{{ route('purchasePlannings.show', $purchasePlanning->id) }}">
                                                {{ $purchasePlanning->description }} ({{ Carbon\Carbon::parse($purchasePlanning->from_at)->format('F j, Y') . ' - ' . Carbon\Carbon::parse($purchasePlanning->to_at)->format('F j, Y') }})
                                            </a>
                                        </td>
                                        <td></td>
                                    </tr>
                                @endif

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Total Volume</span>
                                    </td>
                                        <td>
                                            @if($purchaseRequest->volume)
                                                {{ number_format($purchaseRequest->volume, 2) }}
                                            @endif
                                        </td>
                                    <td class="text-right">
                                        @if($purchaseRequest->purchaseRequestItems->isNotEmpty())
                                            <a href="{{ route('purchaseRequests.calculateVolume', $purchaseRequest->id) }}" class="btn btn-sm btn-primary whitespace-no-wrap">
                                                Calculate Volume
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                                
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Total Weight</span>
                                    </td>
                                    <td>
                                        @if($purchaseRequest->weight)
                                        {{ number_format($purchaseRequest->weight, 2) }}
                                        @endif
                                    </td>
                                    <td class="text-right">
                                        @if($purchaseRequest->purchaseRequestItems->isNotEmpty())
                                            <a href="{{ route('purchaseRequests.calculateWeight', $purchaseRequest->id) }}" class="btn btn-sm btn-primary whitespace-no-wrap">
                                                Calculate Weight
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
