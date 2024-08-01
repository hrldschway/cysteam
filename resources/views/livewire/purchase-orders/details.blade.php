<div>
    <div class="row">
        <div class="col-md-12">
            <div class="card card-custom gutter-b">
                <div class="card-header flex-wrap">
                    <div class="card-title">
                        <h3 class="card-label">
                            Purchase Order Details
                        </h3>
                    </div>
                    <div class="card-toolbar">
                        @if ($purchaseOrder->state != App\Enums\PurchaseOrderState::CANCELLED)
                            <a href="{{ route('purchaseOrders.edit', $purchaseOrder->id) }}"
                                class="btn btn-sm btn-primary font-weight-bolder mr-2">
                                <i class="icon-lg la la-pencil"></i>
                            </a>
                        @elseif($purchaseOrder->state != App\Enums\PurchaseOrderState::COMPLETED)
                            <a class="btn btn-sm btn-primary font-weight-bolder btn-sm mr-2" title="Recalculate"
                                href="{{ route('purchaseOrders.refreshDiscounts', $purchaseOrder->id) }}">
                                <i class="icon-lg la la-refresh"></i>
                            </a>
                        @endif
                        @if ($purchaseOrder->state != App\Enums\PurchaseOrderState::CANCELLED)
                            <div class="dropdown dropdown-inline">
                                <a href="#" class="btn btn-sm btn-success font-weight-bolder no-printme m-1 dropdown-toggle"
                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Quick Actions</a>
                                <div class="dropdown-menu dropdown-menu-sm dropdown-menu-right" style="width: 350px">
                                    <ul class="navi navi-hover">
                                        <li class="navi-header pb-1">
                                            <span class="text-primary text-uppercase font-weight-bold font-size-sm">Select
                                                Action:</span>
                                        </li>

                                        <li class="navi-item">
                                            <a href="{{ route('receiptEntries.receiptEntry', $purchaseOrder->id) }}" class="navi-link">
                                                <span class="navi-icon">
                                                    <i class="flaticon-clipboard"></i>
                                                </span>
                                                <span class="navi-text">Receipt Entry</span>
                                            </a>
                                        </li>

                                        <li class="navi-item">
                                            <a href="{{ route('medias.show', ['purchaseOrders', $purchaseOrder->id]) }}"
                                                class="navi-link">
                                                <span class="navi-icon">
                                                    <i class="la la-plus"></i>
                                                </span>
                                                <span class="navi-text">Attach Sales Invoice</span>
                                            </a>
                                        </li>

                                        <li class="navi-item">
                                            <a href="{{ route('purchaseOrders.purchaseOrderPrint', $purchaseOrder) }}"
                                                class="navi-link">
                                                <span class="navi-icon">
                                                    <i class="la la-print"></i>
                                                </span>
                                                <span class="navi-text">Print P.O</span>
                                            </a>
                                        </li>
                                        @if ($purchaseOrder->state == App\Enums\PurchaseOrderState::COMPLETED())
                                            <li class="navi-item">
                                                <a href="{{ route('purchaseOrders.purchaseOrderReport', $purchaseOrder->id) }}"
                                                    class="navi-link">
                                                    <span class="navi-icon">
                                                        <i class="la la-print"></i>
                                                    </span>
                                                    <span class="navi-text">Purchase Order Report</span>
                                                </a>
                                            </li>
                                        @endif

                                        <li class="navi-item">
                                            <a href="{{ route('purchaseOrders.materialReceivingReport', $purchaseOrder->id) }}"
                                                class="navi-link" target="_blank">
                                                <span class="navi-icon">
                                                    <i class="la la-print"></i>
                                                </span>
                                                <span class="navi-text">Print MRR</span>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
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
                                                <span class="text-muted"> Purchase Order No.</span>
                                            </td>
                                            <td>
                                                {{ $purchaseOrder->purchase_order_no }}
                                            </td>
                                            <td></td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Purchase Request No.</span>
                                            </td>
                                            <td>
                                                {{ $purchaseOrder->name }}
                                            </td>
                                            <td></td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Description</span>
                                            </td>
                                            <td>
                                                {{ $purchaseOrder->description }}
                                            </td>
                                            <td></td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Total Ordered Amount</span>
                                            </td>
                                            <td>
                                                @money($purchaseOrder->total_ordered_amount ?? 0, 'PHP')
                                            </td>
                                            <td></td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Total Gross Sales</span>
                                            </td>
                                            <td>
                                                @money($purchaseOrder->total_gross_sales ?? 0, 'PHP')
                                            </td>
                                            <td class="text-right">
                                                @if($purchaseOrder->total_gross_sales != $updatedTotalGrossSales)
                                                    <a wire:click="$emit('openModal', 'purchase-orders.view-total-gross-profit', {{ json_encode(['updatedTotalGrossSales' => $updatedTotalGrossSales, 'term' => 'Sales']) }})" 
                                                        data-title="View updated total gross sales" data-toggle="tooltip"
                                                        class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1">
                                                        <i class="flaticon-refresh icon-md text-primary"></i>
                                                    </a>
                                                @endif
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Total Gross Profit</span>
                                            </td>
                                            <td>
                                                @money($purchaseOrder->total_gross_sales - $purchaseOrder->total_ordered_amount ?? 0, 'PHP')
                                            </td>
                                            <td class="text-right">
                                                @if($purchaseOrder->total_gross_sales != $updatedTotalGrossSales)
                                                    <a wire:click="$emit('openModal', 'purchase-orders.view-total-gross-profit', {{ json_encode(['updatedTotalGrossSales' => $updatedTotalGrossSales - $purchaseOrder->total_ordered_amount, 'term' => 'Profit']) }})" 
                                                        data-title="View updated total gross profit" data-toggle="tooltip"
                                                        class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1">
                                                        <i class="flaticon-refresh icon-md text-primary"></i>
                                                    </a>
                                                @endif
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Total Received Amount</span>
                                            </td>
                                            <td>
                                                @if ($purchaseOrder->is_finalized)
                                                    @money($purchaseOrder->total_amount ?? 0, 'PHP')
                                                @else
                                                    @money(0 ?? 0, 'PHP')
                                                @endif
                                            </td>
                                            <td></td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Actual Payable Amount</span>
                                            </td>
                                            <td>
                                                @if ($purchaseOrder->is_finalized)
                                                    @money($purchaseOrder->payable_amount ?? 0, 'PHP')
                                                @else
                                                    @money(0 ?? 0, 'PHP')
                                                @endif
                                            </td>
                                            <td></td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> State</span>
                                            </td>
                                            <td>
                                                @switch($purchaseOrder->state)
                                                    @case(App\Enums\PurchaseOrderState::COMPLETED)
                                                        <span class="label label-light-success label-inline whitespace-no-wrap text-uppercase">
                                                            {{ $purchaseOrder->state }}
                                                        </span>
                                                    @break
                                                    @case(App\Enums\PurchaseOrderState::IN_PROGRESS)
                                                        <span class="label label-light-warning label-inline whitespace-no-wrap text-uppercase">
                                                            {{ $purchaseOrder->state }}
                                                        </span>
                                                    @break
                                                    @case(App\Enums\PurchaseOrderState::CANCELLED)
                                                        <span class="label label-light-danger label-inline whitespace-no-wrap text-uppercase">
                                                            {{ $purchaseOrder->state }}
                                                        </span>
                                                    @break
                                                @endswitch
                                            </td>
                                            <td></td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Terms</span>
                                            </td>
                                            <td colspan="2">
                                                {{ $purchaseOrder->terms }}
                                                <button class="btn btn-xs btn-icon btn-primary"
                                                    onclick="Livewire.emit('openModal', 'purchase-orders.edit-terms', {{ json_encode(['purchaseOrderId' => $purchaseOrder->id]) }})">
                                                    <i class="la la-pencil"></i>
                                                </button>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">
                                                    Transaction Number:
                                                </span>
                                            </td>
                                            <td colspan="2">
                                                @if ($purchaseOrder->transaction_number_type)
                                                    {{ $purchaseOrder->transaction_number }}
                                                    <button class="btn btn-xs btn-icon btn-primary"
                                                        onclick="Livewire.emit('openModal', 'purchase-orders.edit-transaction-number', {{ json_encode(['purchaseOrderId' => $purchaseOrder->id]) }})">
                                                        <i class="la la-pencil"></i>
                                                    </button>
                                                @else
                                                    {{ $purchaseOrder->transaction_number }}
                                                    <button class="btn btn-xs btn-icon btn-primary"
                                                        onclick="Livewire.emit('openModal', 'purchase-orders.edit-transaction-number', {{ json_encode(['purchaseOrderId' => $purchaseOrder->id]) }})">
                                                        <i class="la la-pencil"></i>
                                                    </button>
                                                @endif
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Mode Of Payment</span>
                                            </td>
                                            <td>
                                                {{ $purchaseOrder->mode_of_payment }}
                                            </td>
                                            <td></td>
                                        </tr>

                                        @if ($purchaseOrder->mode_of_payment == App\Enums\PurchaseOrderModeOfPayment::CHECK())
                                            <tr>
                                                <td style="width: 25%;">
                                                    <span class="text-muted"> Bank</span>
                                                </td>
                                                <td>
                                                    {{ $purchaseOrder->bank }}
                                                </td>
                                                <td></td>
                                            </tr>

                                            <tr>
                                                <td style="width: 25%;">
                                                    <span class="text-muted"> Bank</span>
                                                </td>
                                                <td>
                                                    {{ $purchaseOrder->check_number }}
                                                </td>
                                                <td></td>
                                            </tr>
                                        @endif

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Is Paid</i></span>
                                            </td>
                                            <td>
                                                @if ($purchaseOrder->is_paid == 1)
                                                    <i class="la la-check text-success"></i>
                                                @else
                                                    <i class="la la-remove text-danger"></i>
                                                @endif
                                            </td>
                                            <td></td>
                                        </tr>

                                        @if ($purchaseOrder->due_date_at)
                                            <tr>
                                                <td style="width: 25%;">
                                                    <span class="text-muted"> Due Date</span>
                                                </td>
                                                <td>
                                                    {{ $purchaseOrder->due_date_at->diffForHumans() }}
                                                </td>
                                                <td></td>
                                            </tr>
                                        @endif

                                        @if ($purchaseOrder->expected_delivery_at)
                                            <tr>
                                                <td style="width: 25%;">
                                                    <span class="text-muted"> Expected Delivery Date</span>
                                                </td>
                                                <td>
                                                    {{ $purchaseOrder->expected_delivery_at->diffForHumans() }}
                                                </td>
                                                <td></td>
                                            </tr>
                                        @endif

                                        @isset($purchaseOrder->supplier)
                                            <tr>
                                                <td style="width: 25%;">
                                                    <span class="text-muted"> Supplier</span>
                                                </td>
                                                <td>
                                                    <a
                                                        href="{{ route('suppliers.show', $purchaseOrder->supplier->id) }}">{{ $purchaseOrder->supplier->name }}</a>
                                                </td>
                                                <td></td>
                                            </tr>
                                        @endisset

                                        @isset($purchaseOrder->purchaseRequest)
                                            <tr>
                                                <td style="width: 25%;">
                                                    <span class="text-muted"> Purchase Request</span>
                                                </td>
                                                <td>
                                                    <a
                                                        href="{{ route('purchaseRequests.show', $purchaseOrder->purchaseRequest->id) }}">{{ $purchaseOrder->purchaseRequest->name }}</a>
                                                </td>
                                                <td></td>
                                            </tr>
                                        @endisset

                                        @isset($purchaseOrder->chartOfAccount)
                                            <tr>
                                                <td style="width: 25%;">
                                                    <span class="text-muted"> Chart Of Account </span>
                                                </td>
                                                <td>
                                                    <a
                                                        href="{{ route('chartOfAccounts.show', $purchaseOrder->chartOfAccount->id) }}">{{ $purchaseOrder->chartOfAccount->name }}</a>
                                                </td>
                                                <td></td>
                                            </tr>
                                        @endisset

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Total Volume</span>
                                            </td>
                                            <td>
                                                @if ($purchaseOrder->volume)
                                                    {{ number_format($purchaseOrder->volume, 2) }}
                                                @endif
                                            </td>
                                            <td class="text-right"> 
                                                <button wire:click="calculateVolume" class="btn btn-sm btn-primary" 
                                                    wire:loading.attr="disabled" wire:target="calculateVolume">
                                                    <div class="d-flex align-items-center">
                                                        <span wire:loading wire:target="calculateVolume" class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>
                                                        <span wire:loading wire:target="calculateVolume">Calculating...</span>
                                                    </div>
                                                    <span wire:loading.remove wire:target="calculateVolume">Calculate Volume</span>
                                                </button>
                                            </td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Total Weight</span>
                                            </td>
                                            <td>
                                                @if ($purchaseOrder->weight)
                                                    {{ number_format($purchaseOrder->weight, 2) }}
                                                @endif
                                            </td>
                                            <td class="text-right">
                                                <button wire:click="calculateWeight" class="btn btn-sm btn-primary" 
                                                    wire:loading.attr="disabled" wire:target="calculateWeight">
                                                    <div class="d-flex align-items-center">
                                                        <span wire:loading wire:target="calculateWeight" class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>
                                                        <span wire:loading wire:target="calculateWeight">Calculating...</span>
                                                    </div>
                                                    <span wire:loading.remove wire:target="calculateWeight">Calculate Weight</span>
                                                </button>
                                            </td>
                                        </tr>

                                        @if ($purchaseOrder->supplier_receipt_number)
                                            <tr>
                                                <td style="width: 25%;">
                                                    <span class="text-muted"> Supplier Receipt</span>
                                                </td>
                                                <td>
                                                    @if ($purchaseOrder->supplier_receipt_type)
                                                        @switch($purchaseOrder->supplier_receipt_type)
                                                            @case('Delivery Receipt')
                                                                DR -
                                                            @break

                                                            @case('Sales Invoice')
                                                                SI -
                                                            @break

                                                            @case('Original Receipt')
                                                                OR -
                                                            @break
                                                        @endswitch
                                                    @endif
                                                    {{ $purchaseOrder->supplier_receipt_number }}
                                                </td>
                                                <td></td>
                                            </tr>
                                        @endif

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Created at</span>
                                            </td>
                                            <td>
                                                {{ date_format($purchaseOrder->created_at, 'F j, Y H:i:s A') }}
                                            </td>
                                            <td></td>
                                        </tr>

                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted"> Updated at</span>
                                            </td>
                                            <td>
                                                {{ date_format($purchaseOrder->updated_at, 'F j, Y H:i:s A') }}
                                            </td>
                                            <td></td>
                                        </tr>
                                        <tr>
                                            <td class="align-top">
                                                @livewire(
                                                    'uploads.upload-care',
                                                    [
                                                        'fileId' => $purchaseOrder->id,
                                                        'fileType' => get_class($purchaseOrder),
                                                        'parentLivewireComponent' => 'purchase-orders.details',
                                                        'parentListener' => 'refresh',
                                                        'buttonLabel' => 'Upload File',
                                                    ],
                                                    key('purchase-order-upload-file-' . $purchaseOrder->id),
                                                )
                                            </td>
                                            <td class="align-top" colspan="2">
                                                <div class="d-flex align-items-center flex-wrap">
                                                    @foreach ($supportingFiles as $file)
                                                        <button class="btn btn-light d-flex align-items-center font-weight-bold mr-2 mb-2">
                                                            <a href="{{ $file->url }}" target="_blank">
                                                                <i class="{{ $file->data['isImage'] ? 'flaticon2-photograph' : 'flaticon-file-2' }}"></i>
                                                                <span class="text-dark-50">
                                                                    {{ $file->name }}
                                                                </span>
                                                            </a>
                                                            <i wire:click="edit({{ $file->id }})" wire:loading.remove wire:target="edit({{ $file->id }})" class="flaticon-edit text-warning ml-5"></i>
                                                            <span wire:loading wire:target="edit({{ $file->id }})" class="spinner spinner-track spinner-warning spinner-sm ml-5 mr-6" role="status" aria-hidden="true"></span>
                                                            <i wire:click="delete({{ $file->id }})" wire:loading.remove wire:target="delete({{ $file->id }})" class="flaticon-delete text-danger ml-1"></i>
                                                            <span wire:loading wire:target="delete({{ $file->id }})" class="spinner spinner-track spinner-danger spinner-sm ml-1 mr-6" role="status" aria-hidden="true"></span>
                                                        </button>
                                                    @endforeach
                                                </div>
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
    </div>
    
    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">Purchase Order Items</h3>
            </div>
        </div>

        <div class="card-body">
            <div class="row justify-content-end">
                <div class="w-100">
                    <div class="form-group mb-0">
                        <div class="input-group">
                            <input wire:model="search" type="search" class="form-control" name="search" placeholder="Search for..." />

                            <div class="input-group-append">
                                <button class="btn btn-secondary" type="submit">Search</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div wire:loading wire:target="search" class="col-md-12 mt-8">
                    <div class="w-100 d-flex justify-content-center align-items-center">
                        <span class="spinner spinner-track spinner-primary spinner-md mr-8" role="status" aria-hidden="true"></span>
                        <span class="text-dark-75 text-xl">Loading...</span>
                    </div>
                </div>
                @if($purchaseOrderItems->isNotEmpty())
                    <div wire:loading.remove wire:target="search" class="row">
                        <div class="col-md-12 table-responsive">
                            <table
                                class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <tr>
                                        <th style="min-width: 200px">Item</th>
                                        <th>Qty</th>
                                        <th class="text-center">UOM</th>
                                        <th class="text-center">Cost</th>
                                        <th class="text-center whitespace-no-wrap">Selling Price</th>
                                        <th class="text-center whitespace-no-wrap" title="Discounted Rate" style="width:200px">Disc Rate</th>
                                        <th class="text-center whitespace-no-wrap" title="Discounted Price">Price/Disc Price</th>
                                        <th class="text-center whitespace-no-wrap">Total Cost</th>
                                        <th class="text-center whitespace-no-wrap">Gross Sales</th>
                                        <th class="text-center whitespace-no-wrap">Gross Profit</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($purchaseOrderItems as $purchaseOrderItem)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @if (method_exists($purchaseOrderItem->item, 'thumbnails') && $purchaseOrderItem->item->thumbnails()->isNotEmpty())
                                                        <img src="{{ $purchaseOrderItem->item->thumbnails()->first()->thumbnail_url }}"
                                                            class="img-thumbnail text-center" style="height: 50px">
                                                    @else
                                                        <div class="symbol symbol-50 symbol-light-success">
                                                            <div class="symbol-label font-size-h5">
                                                                {{ getNameInitials($purchaseOrderItem->item->name) }}
                                                            </div>
                                                        </div>
                                                    @endif

                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            <a href="{{ route('items.show', $purchaseOrderItem->item->id) }}">
                                                                {{ $purchaseOrderItem->item->name }}
                                                                {{ $purchaseOrderItem->item->brand ? '(' . $purchaseOrderItem->item->brand->name . ')' : '' }}
                                                            </a>
                                                        </span>
                                                        <span class="text-muted font-weight-bold">
                                                            #{{ $purchaseOrderItem->id }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>

                                            <td class="text-center">
                                                @foreach ($purchaseOrderItem->sizes as $size)
                                                    <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                        {{ round($size->pivot->total, 3) }}
                                                    </span>
                                                @endforeach

                                                @if ($purchaseOrderItem->piece_quantity)
                                                    <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                        {{ $purchaseOrderItem->piece_quantity }}
                                                    </span>
                                                @endif
                                            </td>

                                            <td>
                                                @foreach ($purchaseOrderItem->sizes as $size)
                                                    <a href="{{ route('sizes.show', $size->id) }}"
                                                        class="line-height-sm d-block font-size-lg pt-3 pb-3">
                                                        {{ $size->unit_of_measurement }}
                                                    </a>
                                                @endforeach

                                                @if ($purchaseOrderItem->piece_quantity)
                                                    <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                        {{ App\Enums\UnitOfMeasurement::PIECE() }}
                                                    </span>
                                                @endif
                                            </td>

                                            <td class="text-center">
                                                @money($purchaseOrderItem->price ?? 0, 'PHP')
                                            </td>

                                            <td class="text-center">
                                                @money($purchaseOrderItem->selling_price ?? 0, 'PHP')
                                            </td>

                                            <td class="text-left">
                                                @php
                                                    $discountedPrice = $purchaseOrderItem->price;
                                                    if (isset($purchaseOrderItem->supplierItem->supplierItemDiscounts)) {
                                                        foreach ($purchaseOrderItem->supplierItem->supplierItemDiscounts as $supplierItemDiscount) {
                                                            if ($supplierItemDiscount->discount > 0) {
                                                                if ($supplierItemDiscount->is_percentage) {
                                                                    $discountedPrice = $discountedPrice - $discountedPrice * ($supplierItemDiscount->discount / 100);
                                                                    echo "Less $supplierItemDiscount->discount% (" . number_format($discountedPrice, 4) . ') <br>';
                                                                } else {
                                                                    $discountedPrice = $discountedPrice - $supplierItemDiscount->discount;
                                                                    echo "Less $supplierItemDiscount->discount (" . number_format($discountedPrice, 4) . ')';
                                                                }
                                                            }
                                                        }
                                                    }
                                                @endphp
                                            </td>

                                            <td class="text-center">
                                                @foreach ($purchaseOrderItem->sizes as $size)
                                                    <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                        @money($discountedPrice * $size->quantity ?? 0, 'PHP')
                                                    </span>
                                                @endforeach

                                                @if ($purchaseOrderItem->piece_quantity)
                                                    <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                        @money($discountedPrice * $purchaseOrderItem->piece_quantity, 'PHP')
                                                    </span>
                                                @endif
                                            </td>

                                            <td class="text-center">
                                                @foreach ($purchaseOrderItem->sizes as $size)
                                                    <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                        @money($discountedPrice * $size->total_quantity ?? 0, 'PHP')
                                                    </span>
                                                @endforeach

                                                @if ($purchaseOrderItem->piece_quantity)
                                                    <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                        @money($discountedPrice * $purchaseOrderItem->piece_quantity, 'PHP')
                                                    </span>
                                                @endif
                                            </td>

                                            <td class="text-center">
                                                @foreach ($purchaseOrderItem->sizes as $size)
                                                    <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                        @money($purchaseOrderItem->selling_price * $size->total_quantity ?? 0, 'PHP')
                                                    </span>
                                                @endforeach

                                                @if ($purchaseOrderItem->piece_quantity)
                                                    <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                        @money($purchaseOrderItem->selling_price * $purchaseOrderItem->piece_quantity, 'PHP')
                                                    </span>
                                                @endif
                                            </td>

                                            <td class="text-center">
                                                @foreach ($purchaseOrderItem->sizes as $size)
                                                    <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                        @money(($purchaseOrderItem->selling_price * $size->total_quantity) - ($discountedPrice * $size->total_quantity) ?? 0, 'PHP')
                                                    </span>
                                                @endforeach

                                                @if ($purchaseOrderItem->piece_quantity)
                                                    <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                        @money(($purchaseOrderItem->selling_price * $purchaseOrderItem->piece_quantity) - ($discountedPrice * $purchaseOrderItem->piece_quantity), 'PHP')
                                                    </span>
                                                @endif
                                            </td>

                                            <td class="text-right">
                                                <div class="d-inline-flex">
                                                    @if (
                                                        ($purchaseOrder->state != 'Cancelled' && !$purchaseOrderItem->receiptEntry) ||
                                                            ($purchaseOrderItem->receiptEntry && $purchaseOrderItem->receiptEntry->is_saved == false))
                                                        <a class="btn btn-sm btn-clean"
                                                            href="{{ route('purchaseOrderItems.comment', [$purchaseOrder->id, $purchaseOrderItem->id]) }}">
                                                            <i class="la la-clock"></i>
                                                        </a>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            @if (method_exists($purchaseOrderItems, 'links'))
                                <div class="d-flex justify-content-center">
                                    {{ $purchaseOrderItems->links() }}
                                </div>
                            @endif
                        </div>
                    </div>
                @else
                    <div class="w-100 d-flex justify-content-center">
                        <div class="d-flex flex-col align-items-center">
                            <span class="svg-icon svg-icon-primary svg-icon-8x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Files\Deleted-folder.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                    <rect x="0" y="0" width="24" height="24"/>
                                    <path d="M3.5,21 L20.5,21 C21.3284271,21 22,20.3284271 22,19.5 L22,8.5 C22,7.67157288 21.3284271,7 20.5,7 L10,7 L7.43933983,4.43933983 C7.15803526,4.15803526 6.77650439,4 6.37867966,4 L3.5,4 C2.67157288,4 2,4.67157288 2,5.5 L2,19.5 C2,20.3284271 2.67157288,21 3.5,21 Z" fill="#000000" opacity="0.3"/>
                                    <path d="M10.5857864,14 L9.17157288,12.5857864 C8.78104858,12.1952621 8.78104858,11.5620972 9.17157288,11.1715729 C9.56209717,10.7810486 10.1952621,10.7810486 10.5857864,11.1715729 L12,12.5857864 L13.4142136,11.1715729 C13.8047379,10.7810486 14.4379028,10.7810486 14.8284271,11.1715729 C15.2189514,11.5620972 15.2189514,12.1952621 14.8284271,12.5857864 L13.4142136,14 L14.8284271,15.4142136 C15.2189514,15.8047379 15.2189514,16.4379028 14.8284271,16.8284271 C14.4379028,17.2189514 13.8047379,17.2189514 13.4142136,16.8284271 L12,15.4142136 L10.5857864,16.8284271 C10.1952621,17.2189514 9.56209717,17.2189514 9.17157288,16.8284271 C8.78104858,16.4379028 8.78104858,15.8047379 9.17157288,15.4142136 L10.5857864,14 Z" fill="#000000"/>
                                </g>
                            </svg><!--end::Svg Icon--></span>
                            @if ($search)
                                <span class="text-lg text-dark mt-5">There are no results for <strong>"{{ $search }}"</strong>.</span>
                            @else
                                <span class="text-lg text-dark mt-5">There are currently no purchase order items.</span>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
