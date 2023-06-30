@extends('layouts.admin')

@section('title', 'Show Purchase Order')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('purchaseOrders.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Purchase Order Details</a>
    </li>
@endsection

@section('content')
    <div class="card-toolbar text-right m-2 offset-md-4 d-flex justify-content-end">
        @if ($purchaseOrder->state != 'Cancelled')
            <div class="card-toolbar">
                <div class="dropdown dropdown-inline">
                    <a href="#" class="btn btn-white font-weight-bolder no-printme m-1 dropdown-toggle"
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
            </div>
        @endif
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card card-custom mb-10">
                <div class="card-header flex-wrap">
                    <div class="card-title">
                        <h3 class="card-label">
                            Purchase Order Details
                        </h3>
                    </div>
                    <div class="card-toolbar">
                        @if ($purchaseOrder->state != App\Enums\PurchaseOrderState::CANCELLED)
                            <a href="{{ route('purchaseOrders.edit', $purchaseOrder->id) }}"
                                class="btn btn-primary font-weight-bolder btn-sm m-2">
                                <i class="icon-xl la la-pencil"></i>
                            </a>
                        @elseif($purchaseOrder->state != App\Enums\PurchaseOrderState::COMPLETED)
                            <a class="btn btn-primary font-weight-bolder btn-sm m-2" title="Recalculate"
                                href="{{ route('purchaseOrders.refreshDiscounts', $purchaseOrder->id) }}">
                                <i class="icon-xl la la-refresh"></i>
                            </a>
                        @endif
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
                                                {{ $purchaseOrder->state }}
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
                                                <a href="{{ route('purchaseOrders.calculateVolume', $purchaseOrder->id) }}"
                                                    class="btn btn-sm btn-primary">
                                                    Calculate Volume
                                                </a>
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
                                                <a href="{{ route('purchaseOrders.calculateWeight', $purchaseOrder->id) }}"
                                                    class="btn btn-sm btn-primary">
                                                    Calculate Weight
                                                </a>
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
                                    </tbody>
                                </table>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Purchase Order Items table --}}
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">Purchase Order Items</h3>
            </div>
        </div>

        <div class="card-body">
            <div class="row justify-content-end">
                <div class="w-100">
                    <form action="{{ route('purchaseOrders.show', $purchaseOrder->id) }}" method="GET">
                        <div class="form-group">
                            <div class="input-group">
                                <input type="text" class="form-control" name="searchPurchaseOrderItem"
                                    value="{{ request()->searchPurchaseOrderItem }}" placeholder="Search for..." />

                                <div class="input-group-append">
                                    <button class="btn btn-secondary" type="submit">Search</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12 table-responsive">
                        <table
                            class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>Qty</th>
                                    <th class="text-center">UOM</th>
                                    <th class="text-center">Gross Price</th>
                                    <th class="text-center" title="Discounted Rate" style="width:200px">Disc Rate</th>
                                    <th class="text-center" title="Discounted Price">Price/Disc Price</th>
                                    <th class="text-center">Total</th>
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
                                                            {{ strToUpper(substr($purchaseOrderItem->item->name, 0, 3)) }}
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
            </div>
        </div>
    </div>
    {{-- Purchase Order Items table --}}
@endsection
