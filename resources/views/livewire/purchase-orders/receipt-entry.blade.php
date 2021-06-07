<div class="row">
    <div class="col-md-12">
        <div class="card card-custom mb-10">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label">
                        Purchase Order Info
                    </h3>
                </div>
            </div>
            <div class="card-body">
                <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                    <div class="row">
                        <div class="col-sm-12">
                            <table
                                class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                                <tbody>
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Purchase Order No.</span>
                                        </td>
                                        <td>
                                            <a href="{{ route('purchaseOrders.show', $purchaseOrder->id) }}">
                                                {{ $purchaseOrder->purchase_order_no }}
                                            </a>
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Name</span>
                                        </td>
                                        <td>
                                            {{ $purchaseOrder->name }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> State</span>
                                        </td>
                                        <td>
                                            {{ $purchaseOrder->state }}
                                        </td>
                                    </tr>

                                    @if($purchaseOrder->purchaseOrderItems->first()->receiptEntry->is_saved)
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Invoice No</span>
                                            </td>
                                            <td>
                                                <input wire:change="setInvoiceNumber($event.target.value)" 
                                                    name="invoiceNumber" value="{{ $purchaseOrder->invoice_number }}" 
                                                    type="text" class="form-control 
                                                    @if($invoiceNumberStatusMessage) border-success @endif">

                                                @if($invoiceNumberStatusMessage)
                                                    <span class="valid-feedback mr-2 d-block" role="alert">
                                                        <strong>{{ $invoiceNumberStatusMessage }}</strong>
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if($messageStatus)
            <div class="alert alert-success alert-styled-left alert-dismissible">
                <button type="button" class="close" data-dismiss="alert">
                    <span>&times;</span>
                </button>
                {{ $messageStatus }}
            </div>
        @endif
        
        <div class="card card-custom gutter-b">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label">
                        Purchase Order Items
                    </h3>
                </div>
                @if($isFinalizable)
                    <div class="card-toolbar">
                        <a wire:click="finalizeReceiptEntries" class="btn btn-primary font-weight-bolder m-2">
                            Finalize Receipt Entries
                        </a>
                    </div>
                @endif
            </div>
            <!--begin::Body-->
            <div class="card-body p-0">
                @if ($purchaseOrder->purchaseOrderItems->isNotEmpty())
                    <!--begin::Shopping Cart-->
                    <div class="table-responsive">
                        <table class="table">
                            <!--begin::Cart Header-->
                            <thead>
                                <tr>
                                    <th class="text-center" style="width: 20%">Item</th>
                                    <th class="text-center">Unit Of Measurement</th>
                                    <th class="text-center">Ordered Quantity</th>
                                    <th class="text-center">Received Quantity</th>
                                    <th class="text-center" style="width: 16%;">Cost Per Unit</th>
                                    <th class="text-center">Total Cost</th>
                                    <th class="text-center"></th>
                                </tr>
                            </thead>
                            <!--end::Cart Header-->
                            <tbody>
                                @foreach($receiptEntries as $receiptEntry)           
                                    @livewire('receipt-entries.single-receipt-entry', 
                                        ['receiptEntry' => $receiptEntry->id], 
                                        key(now() . '-receipt-entry-' . $receiptEntry->id))
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <!--end::Shopping Cart-->

                    @if(method_exists($purchaseOrderItems, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $purchaseOrderItems->links() }}
                        </div>
                    @endif
                @endif
            </div>
            <!--end::Body-->
        </div>

        <div class="card card-custom gutter-b">
            <div class="card card-custom card-stretch gutter-b">
                <div class="card-header align-items-center border-0 mt-4">
                    <h3 class="card-title align-items-start flex-column">
                        <span class="font-weight-bolder text-dark">History</span>
                    </h3>
                </div>

                <div class="card-body pt-4 overflow-auto">
                    <div class="timeline timeline-6 mt-3">
                        @foreach ($purchaseOrderItems as $purchaseOrderItem)
                            @if ($purchaseOrderItem->receiptEntryInventories)
                                @foreach ($purchaseOrderItem->receiptEntryInventories()
                                    ->orderByDesc('created_at')->get() as $receiptEntryInventory)
                                    <div class="timeline-item align-items-start">
                                        <div class="timeline-label font-weight-bolder text-muted font-size-lg">
                                            {{ Carbon\Carbon::createFromFormat('Y-m-d H:i:s', 
                                                $receiptEntryInventory->history->created_at)->format('d-m-Y') }}
                                        </div>
                                        <div class="timeline-badge">
                                            <i class="fa fa-genderless text-success icon-xl"></i>
                                        </div>
                                        <div class="timeline-content d-flex">
                                            <span class="font-weight-bolder text-dark-75 pl-3 font-size-lg">
                                                {{ $receiptEntryInventory->history->description }}
                                            </span>
                                        </div>
                                        <div
                                            class="font-weight-mormal font-size-sm timeline-content text-muted pl-3 text-right mr-5">
                                            {{ \Carbon\Carbon::createFromTimeStamp(strtotime($receiptEntryInventory->history->created_at))->diffForHumans() }}
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                            @if ($purchaseOrderItem->inventories)
                                @foreach ($purchaseOrderItem->inventories()->orderByDesc('created_at')->get() as $inventory)
                                    <div class="timeline-item align-items-start">
                                        <div class="timeline-label font-weight-bolder text-muted font-size-lg">
                                            {{ Carbon\Carbon::createFromFormat('Y-m-d H:i:s', 
                                                $inventory->history->created_at)->format('d-m-Y') }}
                                        </div>
                                        <div class="timeline-badge">
                                            <i class="fa fa-genderless text-success icon-xl"></i>
                                        </div>
                                        <div class="timeline-content d-flex">
                                            <span class="font-weight-bolder text-dark-75 pl-3 font-size-lg">
                                                {{ $inventory->history->description }}
                                            </span>
                                        </div>
                                        <div
                                            class="font-weight-mormal font-size-sm timeline-content text-muted pl-3 text-right mr-5">
                                            {{ \Carbon\Carbon::createFromTimeStamp(strtotime(
                                                $inventory->history->created_at))
                                                ->diffForHumans() }}
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    window.addEventListener('swal:confirm', event => {
        console.log(event);
        Swal.fire({
            title: "Are you sure?",
            text: "You won't be able to revert this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, save receipt entry!",
            cancelButtonText: "No, cancel!",
            reverseButtons: true
        }).then(function (result) {
            if (result.value) {
                @this.saveReceiptEntry(event.detail.receiptEntryId);
            }
        });
    });

    window.addEventListener('scroll',function() {
            localStorage.setItem('scrollPosition',window.scrollY);
        },false);

    window.addEventListener('load',function() {
        if(localStorage.getItem('scrollPosition') !== null)
        window.scrollTo(0, localStorage.getItem('scrollPosition'));
    },false);
</script>
@endpush
