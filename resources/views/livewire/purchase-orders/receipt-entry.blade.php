<div class="row">
    <div class="col-md-12">
        @if($messageStatus)
            <!-- Status alert -->
            <div class="alert alert-success alert-styled-left alert-dismissible">
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                {{ $messageStatus }}
            </div>
            <!-- Status alert -->
        @endif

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
                            <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                                <tbody>
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Purchase Order No.</span>
                                        </td>
                                        <td>
                                            {{ $purchaseOrder->purchase_order_no }}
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
                                            <input wire:model.debounce.1000ms="purchaseOrder.invoice_number" type="text" class="form-control">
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

        <div class="card card-custom gutter-b">
            <!--begin::Header-->
            <div class="card-header pt-5 pl-5">
                <h3 class="card-title align-items-start flex-column mb-2"> Purchase Order Items</h3>
            </div>
            <!--end::Header-->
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
                                    <th class="text-center">Ordered Quantity</th>
                                    <th class="text-center">Unit Of Measurement</th>
                                    <th class="text-center">Received Quantity</th>
                                    <th class="text-center">Balance</th>
                                    <th class="text-center">Cost Per Unit</th>
                                    <th class="text-center">Total Cost</th>
                                    <th class="text-center"></th>
                                </tr>
                            </thead>
                            <!--end::Cart Header-->
                            <tbody>
                                @foreach($purchaseOrderItems as $purchaseOrderItem)
                                    <tr wire:key="{{ $purchaseOrder->id }}" class="item-wrapper">
                                        {{-- Item --}}
                                        <td class="align-middle">
                                            <div class="d-flex align-items-center">
                                            @php $item = App\Models\Item::where('id', $purchaseOrderItem->item_id)->first() @endphp
                                            <div class="symbol symbol-50 symbol-light-success">
                                                <div class="symbol-label font-size-h5">
                                                    {{ Str::upper(substr($item->name, 0, 3)) }}
                                                </div>
                                            </div>
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-1">
                                                        <a href="{{ route('items.show', $item->id) }}">
                                                            {{ $item->name }}
                                                        </a>
                                                    </span>
                                                    @if($item->brand && $item->brand->name)
                                                        <span class="label label-sm label-light-gray label-inline text-truncate">
                                                            {{ $item->brand->name }}
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        {{-- Item --}}

                                        {{-- Ordered Quantity --}}
                                        <td class="align-middle">
                                            <div class="text-center">
                                                @php $totalSizeQuantity = 0 @endphp
                                                @foreach($purchaseOrderItem->sizes as $size)
                                                    <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                        @php $totalSizeQuantity += ($size->quantity * $size->pivot->total) @endphp
                                                        <span class="form-control border-0 flex-fill">
                                                            {{ $size->pivot->total }}
                                                        </span>
                                                    </span>
                                                @endforeach
                                                @if($purchaseOrderItem->piece_quantity > 0)
                                                    <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                        <span class="form-control border-0 flex-fill">
                                                            {{ $purchaseOrderItem->quantity - $totalSizeQuantity }}
                                                        </span>
                                                    </span>
                                                @endif
                                            </div>
                                        </td>
                                        {{-- Ordered Quantity --}}

                                        {{-- Unit Of Measurement --}}
                                        <td class="align-middle">
                                            <div class="text-center">
                                                @php $totalSizeQuantity = 0 @endphp
                                                @foreach($purchaseOrderItem->sizes as $size)
                                                    <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                        @php $totalSizeQuantity += ($size->quantity * $size->pivot->total) @endphp
                                                        @if(object_get($size->pivot, 'total', 1) > 1)
                                                            <span class="form-control border-0 flex-fill">
                                                                {{ Str::plural($size->name) }}
                                                            </span>
                                                        @else
                                                            <span class="form-control border-0 flex-fill">
                                                                {{ $size->name }}
                                                            </span>
                                                        @endif
                                                    </span>
                                                @endforeach
                                                @if($purchaseOrderItem->piece_quantity > 0)
                                                    <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                        @if(($purchaseOrderItem->quantity - $totalSizeQuantity) > 1)
                                                            <span class="form-control border-0 flex-fill">
                                                                Pieces
                                                            </span>
                                                        @else
                                                            <span class="form-control border-0 flex-fill">
                                                                Piece
                                                            </span>
                                                        @endif
                                                    </span>
                                                @endif
                                            </div>
                                        </td>
                                        {{-- Unit Of Measurement --}}

                                        {{-- Received Quantity --}}
                                        <td class="align-middle">
                                            @if ($purchaseOrderItem->receiptEntry->is_saved != 1)
                                                @php $totalSizeQuantity = 0 @endphp
                                                @foreach($purchaseOrderItem->receiptEntry->sizes as $size)
                                                    @php $totalSizeQuantity += ($size->quantity * $size->pivot->total) @endphp
                                                    <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                        @livewire('purchase-orders.receipt-entry-data', 
                                                            ['receiptEntryId' => $purchaseOrderItem->receiptEntry->id,
                                                            'columnName' => 'size',
                                                            'sizeId' => $size->id,
                                                            'value' => $size->pivot->total], 
                                                            key(time() . $purchaseOrderItem->receiptEntry->id . '-received_quantity'))
                                                    </span>
                                                @endforeach
                                                @if($purchaseOrderItem->piece_quantity > 0)
                                                    <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                        @livewire('purchase-orders.receipt-entry-data', 
                                                            ['receiptEntryId' => $purchaseOrderItem->receiptEntry->id,
                                                            'columnName' => 'size',
                                                            'value' => ($purchaseOrderItem->receiptEntry->piece_quantity)], 
                                                            key(time() . $purchaseOrderItem->receiptEntry->id . '-received_quantity'))
                                                    </span>
                                                @endif
                                            @else
                                                <div class="text-center">
                                                    @php $totalSizeQuantity = 0 @endphp
                                                    @foreach($purchaseOrderItem->sizes as $size)
                                                        @php $totalSizeQuantity += ($size->quantity * $size->pivot->total) @endphp
                                                        <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                            <span class="form-control border-0 flex-fill">
                                                                {{ object_get($size->pivot, 'total', 0) }}
                                                            </span>
                                                        </span>
                                                    @endforeach
                                                    @if($purchaseOrderItem->piece_quantity > 0)
                                                        <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                            <span class="form-control border-0 flex-fill">
                                                                {{ $purchaseOrderItem->receiptEntry->piece_quantity }}
                                                            </span>
                                                        </span>
                                                    @endif
                                                </div>
                                            @endif
                                        </td>
                                        {{-- Received Quantity --}}
                                        
                                        {{-- Balance --}}
                                        <td class="align-middle">
                                            <div class="text-center">
                                                @php $totalSizeQuantity = 0 @endphp
                                                @foreach($purchaseOrderItem->sizes as $size)
                                                    @php $totalSizeQuantity += ($size->quantity * $size->pivot->total) @endphp
                                                    <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                        <span class="form-control border-0 flex-fill">
                                                            {{ 
                                                                (object_get($purchaseOrderItem->sizes()->where('sizes.id', 
                                                                    $size->id)->first()->pivot, 'total', 1) - 
                                                                    object_get($purchaseOrderItem->receiptEntry->sizes()
                                                                    ->where('sizes.id', $size->id)->first()->pivot, 'total', 0))
                                                            }}
                                                        </span>
                                                    </span>
                                                @endforeach
                                                @if($purchaseOrderItem->piece_quantity > 0)
                                                    <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                        <span class="form-control border-0 flex-fill">
                                                            {{ ($purchaseOrderItem->piece_quantity 
                                                                - $purchaseOrderItem->receiptEntry->piece_quantity) }}
                                                        </span>
                                                    </span>
                                                @endif
                                            </div>
                                        </td>
                                        {{-- Balance --}}

                                        {{-- Cost Per Unit --}}
                                        <td class="align-middle">
                                            @if ($purchaseOrderItem->receiptEntry->is_saved != 1)
                                                @php $totalSizeQuantity = 0 @endphp
                                                @foreach($purchaseOrderItem->sizes as $size)
                                                    @php $totalSizeQuantity += ($size->quantity * $size->pivot->total) @endphp
                                                    <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                        @livewire('purchase-orders.receipt-entry-data', 
                                                            ['receiptEntryId' => $purchaseOrderItem->receiptEntry->id,
                                                            'columnName' => 'cost_per_unit',
                                                            'sizeId' => $size->id,
                                                            'value' => ($purchaseOrderItem->receiptEntry->cost_per_unit *
                                                                    object_get($purchaseOrderItem->sizes()->where('sizes.id', 
                                                                    $size->id)->first(), 'quantity', 1))], 
                                                            key(time() . $purchaseOrderItem->receiptEntry->id . '-balance'))
                                                    </span>
                                                @endforeach
                                                @if($purchaseOrderItem->piece_quantity > 0)
                                                    <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                        @livewire('purchase-orders.receipt-entry-data', 
                                                            ['receiptEntryId' => $purchaseOrderItem->receiptEntry->id,
                                                            'columnName' => 'cost_per_unit',
                                                            'value' =>  $purchaseOrderItem->receiptEntry->cost_per_unit], 
                                                            key(time() . $purchaseOrderItem->receiptEntry->id . '-balance'))
                                                    </span>
                                                @endif
                                            @else
                                                <div class="text-center">
                                                    @php $totalSizeQuantity = 0 @endphp
                                                    @foreach($purchaseOrderItem->sizes as $size)
                                                        @php $totalSizeQuantity += ($size->quantity * $size->pivot->total) @endphp
                                                        <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                            <span class="form-control border-0 flex-fill">
                                                                @money(($purchaseOrderItem->receiptEntry->cost_per_unit *
                                                                object_get($purchaseOrderItem->sizes()->where('sizes.id', 
                                                                $size->id)->first(), 'quantity', 1)) ?? 0, 'PHP')
                                                            </span>
                                                        </span>
                                                    @endforeach
                                                    @if($purchaseOrderItem->piece_quantity > 0)
                                                        <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                            <span class="form-control border-0 flex-fill">
                                                                @money($purchaseOrderItem->receiptEntry->cost_per_unit ?? 0, 'PHP')
                                                            </span>
                                                        </span>
                                                    @endif
                                                </div>
                                            @endif
                                        </td>
                                        {{-- Cost Per Unit --}}

                                        {{-- Total Cost --}}
                                        <td class="align-middle">
                                            @php $totalSizeQuantity = 0 @endphp
                                            @foreach($purchaseOrderItem->receiptEntry->sizes as $size)
                                                @php $totalSizeQuantity += ($size->quantity * $size->pivot->total) @endphp
                                                <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                    <span class="form-control border-0 flex-fill">
                                                        @money(($purchaseOrderItem->receiptEntry->cost_per_unit *
                                                            ($size->quantity * $size->pivot->total)) ?? 0, 'PHP')
                                                    </span>
                                                </span>
                                            @endforeach
                                            @if($purchaseOrderItem->piece_quantity > 0)
                                                <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                    <span class="form-control border-0 flex-fill">
                                                        @money($purchaseOrderItem->receiptEntry->cost_per_unit 
                                                            * $purchaseOrderItem->receiptEntry->piece_quantity ?? 0, 'PHP')
                                                    </span>
                                                </span>
                                            @endif
                                        </td>
                                        {{-- Total Cost --}}

                                        {{-- Actions --}}
                                        <td class="align-middle">
                                            @if($purchaseOrderItem->receiptEntry->balance === 0)
                                                <div class="d-inline-flex align-items-center">
                                                    @if ($purchaseOrderItem->receiptEntry->is_saved != 1)
                                                        <button wire:click="confirm({{ $purchaseOrderItem->receiptEntry->id }})" type="submit" value="Save" class="flex-fill">
                                                            <i class="fas fa-lock-open"></i>
                                                        </button>
                                                    @else
                                                        <i class="fas fa-lock mr-3"></i>
                                                        @if ($purchaseOrderItem->receiptEntry->received_quantity != $purchaseOrderItem->inventories->sum('quantity'))
                                                            <a href="{{ route('receiptEntries.inventory', $purchaseOrderItem->receiptEntry->id) }}"> 
                                                                <button class="btn btn-success font-weight-bolder text-nowrap">To Inventory</button>
                                                            </a> 
                                                        @endif
                                                    @endif
                                                </div>
                                            @endif
                                        </td>
                                        {{-- Actions --}}
                                    </tr>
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
                                @foreach ($purchaseOrderItem->receiptEntryInventories()->orderByDesc('created_at')->get() as $receiptEntryInventory)
                                    <div class="timeline-item align-items-start">
                                        <div class="timeline-label font-weight-bolder text-muted font-size-lg">
                                            {{ Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $receiptEntryInventory->history->created_at)->format('d-m-Y') }}
                                        </div>
                                        <div class="timeline-badge">
                                            <i class="fa fa-genderless text-success icon-xl"></i>
                                        </div>
                                        <div class="timeline-content d-flex">
                                            <span class="font-weight-bolder text-dark-75 pl-3 font-size-lg">
                                                {{ $receiptEntryInventory->history->description }}
                                            </span>
                                        </div>
                                        <div class="font-weight-mormal font-size-sm timeline-content text-muted pl-3 text-right mr-5">
                                            {{ \Carbon\Carbon::createFromTimeStamp(strtotime($receiptEntryInventory->history->created_at))->diffForHumans() }}
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                            @if ($purchaseOrderItem->inventories)
                                    @foreach ($purchaseOrderItem->inventories()->orderByDesc('created_at')->get() as $inventory)
                                    <div class="timeline-item align-items-start">
                                        <div class="timeline-label font-weight-bolder text-muted font-size-lg">
                                            {{ Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $inventory->history->created_at)->format('d-m-Y') }}
                                        </div>
                                        <div class="timeline-badge">
                                            <i class="fa fa-genderless text-success icon-xl"></i>
                                        </div>
                                        <div class="timeline-content d-flex">
                                            <span class="font-weight-bolder text-dark-75 pl-3 font-size-lg">
                                                {{ $inventory->history->description }}
                                            </span>
                                        </div>
                                        <div class="font-weight-mormal font-size-sm timeline-content text-muted pl-3 text-right mr-5">
                                            {{ \Carbon\Carbon::createFromTimeStamp(strtotime($inventory->history->created_at))->diffForHumans() }}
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
            }).then(function(result) {
                if (result.value) {
                    @this.saveReceiptEntry(event.detail.receiptEntryId);
                }
            });
        });
    </script>
@endpush