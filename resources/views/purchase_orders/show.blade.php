@extends('layouts.admin')

@section('title', 'Show Purchase Order')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a href="{{ route('purchaseOrders.index') }}" class="text-primary">Purchase Orders</a>
</li>
<li class="breadcrumb-item">
    <a class="text-muted">Purchase Order Details</a>
</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <a href="{{ route('purchaseOrders.print', $purchaseOrder) }}"
            class="btn btn-primary font-weight-bolder m-2 mr-5 float-right"><i class="icon-xl la la-print"></i>Print
            P.O</a>
        <a href="{{ route('medias.show', ['purchaseOrders', $purchaseOrder->id]) }}"
            class="btn btn-primary font-weight-bolder no-printme m-2 float-right d-flex">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-1" fill="none" viewBox="0 0 24 24"
                stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
            </svg>
            Attach Sales Invoice
        </a>
    </div>
</div>
<div class="row">
    <div class="col-md-7">
        <div class="card card-custom mb-10">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label">
                        Purchase Order Info
                    </h3>
                </div>
                <div class="card-toolbar">
                    <a href="{{ route('purchaseOrders.edit', $purchaseOrder->id) }}"
                        class="btn btn-primary font-weight-bolder m-2">
                        <i class="icon-xl la la-pencil"></i>
                    </a>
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
                                            <span class="text-muted"> Description</span>
                                        </td>
                                        <td>
                                            {{ $purchaseOrder->description }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Gross Amount</span>
                                        </td>
                                        <td>
                                            @money($purchaseOrder->total_amount ?? 0, 'PHP')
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

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Terms</span>
                                        </td>
                                        <td>
                                            {{ $purchaseOrder->terms }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Mode Of Payment</span>
                                        </td>
                                        <td>
                                            {{ $purchaseOrder->mode_of_payment }}
                                        </td>
                                    </tr>

                                    @if($purchaseOrder->mode_of_payment ==
                                    App\Enums\PurchaseOrderModeOfPayment::CHECK())
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Bank</span>
                                        </td>
                                        <td>
                                            {{ $purchaseOrder->bank }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Bank</span>
                                        </td>
                                        <td>
                                            {{ $purchaseOrder->check_number }}
                                        </td>
                                    </tr>
                                    @endif

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Is Paid</i></span>
                                        </td>
                                        <td>
                                            @if($purchaseOrder->is_paid == 1)
                                            <i class="la la-check text-success"></i>
                                            @else
                                            <i class="la la-remove text-danger"></i>
                                            @endif
                                        </td>
                                    </tr>

                                    @if($purchaseOrder->due_date_at)
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Due Date</span>
                                        </td>
                                        <td>
                                            {{ $purchaseOrder->due_date_at->diffForHumans() }}
                                        </td>
                                    </tr>
                                    @endif

                                    @if($purchaseOrder->expected_delivery_at)
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Expected Delivery Date</span>
                                        </td>
                                        <td>
                                            {{ $purchaseOrder->expected_delivery_at->diffForHumans()  }}
                                        </td>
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
                                    </tr>
                                    @endisset

                                    @if($purchaseOrder->payable)
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Account Type</span>
                                        </td>
                                        <td>
                                            {{ $purchaseOrder->payable->account_type }}
                                        </td>
                                    </tr>
                                    @endif

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Created at</span>
                                        </td>
                                        <td>
                                            {{ date_format($purchaseOrder->created_at, 'F j, Y H:i:s A')  }}
                                        </td>
                                    </tr>

                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Updated at</span>
                                        </td>
                                        <td>
                                            {{ date_format($purchaseOrder->updated_at, 'F j, Y H:i:s A')  }}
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
    <div class="col-md-5">
        <div class="card card-custom mb-10">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label"> Discounts </h3>
                </div>
                <div class="card-toolbar">
                    <a class="btn btn-primary font-weight-bolder btn-sm" href = "{{ route('purchaseOrders.refreshDiscounts', $purchaseOrder->id) }}">
                        <i class="icon-xl la la-refresh"></i>
                    </a>
                </div>
            </div>
            <div class="card-body">
                <span class="card-label font-weight-bold font-size-h4 text-dark-75">Purchase Item's Discount</span>

                <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                    <tbody>
                        @foreach ($purchaseOrder->purchaseDiscountSummaries->where('is_item_discount', 1) as $purchaseDiscountSummary)
                            <tr>
                                <td>{{ $purchaseDiscountSummary->supplierItemDiscount->description }}</td>
                                <td>{{ $purchaseDiscountSummary->supplierItemDiscount->discount }} {{ $purchaseDiscountSummary->supplierItemDiscount->is_percentage ? "%" : "" }}</td>
                                <td>{{ $purchaseDiscountSummary->total_discount }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <span class="card-label font-weight-bold font-size-h4 text-dark-75">Purchase Discount</span>

                <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                    <tbody>
                        @foreach ($purchaseOrder->purchaseDiscountSummaries->where('is_item_discount', 0) as $purchaseDiscountSummary)
                            <tr>
                                <td>{{ $purchaseDiscountSummary->supplierDiscount->description }}</td>
                                <td>{{ $purchaseDiscountSummary->supplierDiscount->discount }} {{ $purchaseDiscountSummary->supplierDiscount->is_percentage ? "%" : "" }}</td>
                                <td>{{ $purchaseDiscountSummary->total_discount }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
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

                    <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                        <thead>
                            <tr>
                                <th style="width: 30px">ID</th>
                                <th>Item</th>
                                <th>Qty</th>
                                <th class="text-center">UOM</th>
                                <th class="text-center">Gross Price</th>
                                <th class="text-center" title="Discounted Rate" style="width:200px">Disc Rate</th>
                                <th class="text-center" title="Discounted Price">Price/Disc Price</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($purchaseOrderItems as $purchaseOrderItem)
                                <tr>
                                    <td>{{ $purchaseOrderItem->id }}</td>

                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if((method_exists($purchaseOrderItem->item, 'thumbnails') && $purchaseOrderItem->item->thumbnails()->isNotEmpty()))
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
                                                    </a>
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="text-center">
                                        @foreach($purchaseOrderItem->sizes as $size)
                                            <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                {{ $size->pivot->total }}
                                            </span>
                                        @endforeach

                                        @if($purchaseOrderItem->piece_quantity)
                                            <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                {{ $purchaseOrderItem->piece_quantity }}
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        @foreach($purchaseOrderItem->sizes as $size)
                                            <a href="{{ route('sizes.show', $size->id) }}" class="line-height-sm d-block font-size-lg pt-3 pb-3">
                                                {{ $size->unit_of_measurement }}
                                            </a>
                                        @endforeach

                                        @if($purchaseOrderItem->piece_quantity)
                                            <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                {{ App\Enums\UnitOfMeasurement::PIECE() }}
                                            </span>
                                        @endif
                                    </td>

                                    <td class="text-right">
                                        {{ $purchaseOrderItem->price }}
                                    </td>

                                    <td class="text-right">
                                        @php
                                            $discountedPrice = $purchaseOrderItem->price;
                                            if (isset($purchaseOrderItem->supplierItem->supplierItemDiscounts)) {
                                                foreach ($purchaseOrderItem->supplierItem->supplierItemDiscounts as $supplierItemDiscount) {
                                                    if ($supplierItemDiscount->is_percentage) {
                                                        $discountedPrice = $discountedPrice - ($discountedPrice * ($supplierItemDiscount->discount / 100));
                                                        echo "Less $supplierItemDiscount->discount%: $discountedPrice <br>";
                                                    }else{
                                                        $discountedPrice = $discountedPrice - $supplierItemDiscount->discount;
                                                        echo "Less $supplierItemDiscount->discount: $discountedPrice <br>";
                                                    }
                                                }
                                            }
                                        @endphp
                                    </td>

                                    <td class="text-center">
                                        @foreach($purchaseOrderItem->sizes as $size)
                                            <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                @money($discountedPrice * $size->quantity ?? 0, 'PHP')
                                            </span>
                                        @endforeach

                                        @if($purchaseOrderItem->piece_quantity)
                                            <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                @money($discountedPrice * $purchaseOrderItem->piece_quantity , 'PHP')
                                            </span>
                                        @endif
                                    </td>

                                    <td class="text-right">
                                        <div class="d-inline-flex">
                                            @if($purchaseOrderItem->state != $purchaseOrderItemStates['COMPLETED'])
                                            @if($purchaseOrderItem->state != $purchaseOrderItemStates['PENDING'])
                                            <a href="{{ route('purchaseOrderItems.edit', [$purchaseOrder->id, $purchaseOrderItem->id]) }}"
                                                class="btn btn-sm btn-clean btn-icon">
                                                <i class="la la-edit"></i>
                                            </a>
    
                                            <a class="btn btn-sm btn-clean"
                                                href="{{ route('purchaseOrderItems.comment', [$purchaseOrder->id, $purchaseOrderItem->id]) }}">
                                                <i class="la la-clock"></i>
                                            </a>
                                            @endif
    
                                            <form class="d-inline"
                                                action="{{ route('purchaseOrderItems.completed', [$purchaseOrder->id, $purchaseOrderItem->id]) }}"
                                                method="post">
                                                @csrf
                                                <button class="btn btn-sm btn-clean btn-icon" type="submit">
                                                    <i class="la la-check"></i>
                                                </button>
                                            </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>



                    {{-- <table
                        class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-center">
                        <thead>
                            <tr>
                                <th class="text-left">Item</th>
                                <th>Quantity</th>
                                <th>Unit of Measurement</th>
                                <th>Price</th>
                                <th>Discount Rate</th>
                                <th>Discounted Price</th>
                                <th>Remarks Count</th>
                                <th>State</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($purchaseOrderItems as $purchaseOrderItem)
                            <tr>
                                <td>
                                    @if($purchaseOrderItem->item)
                                    <div class="d-flex align-items-center">
                                        @if ($purchaseOrderItem->item->thumbnails()->isNotEmpty())
                                        <img src="{{ Storage::url($purchaseOrderItem->item->thumbnails()->first()->id . '/conversions/thumbnail/' . $purchaseOrderItem->item->thumbnails()->first()->file_name) }}"
                                            class="img-thumbnail text-center" style="height: 60px"
                                            alt="{{ $purchaseOrderItem->item->name }} image.">
                                        @else
                                        <div class="symbol symbol-60 symbol-light-success">
                                            <div class="symbol-label font-size-h5">
                                                {{ strToUpper(substr($purchaseOrderItem->item->name, 0, 3)) }}
                                            </div>
                                        </div>
                                        @endif

                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                <a
                                                    href="{{ route('purchaseOrderItems.show', [$purchaseOrder->id, $purchaseOrderItem->id]) }}">
                                                    {{ $purchaseOrderItem->item->name }}
                                                </a>
                                            </span>
                                        </div>
                                    </div>
                                    @endif
                                </td>
                                <td>
                                    @php $totalSizeQuantity = 0 @endphp
                                    @foreach($purchaseOrderItem->sizes as $size)
                                    @php $totalSizeQuantity += ($size->quantity * $size->pivot->total) @endphp
                                    <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                        {{ $size->pivot->total }}
                                    </span>
                                    @endforeach

                                    @if($purchaseOrderItem->quantity > $totalSizeQuantity)
                                    <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                        {{ $purchaseOrderItem->quantity - $totalSizeQuantity }}
                                    </span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    @php $totalSizeQuantity = 0 @endphp
                                    @foreach($purchaseOrderItem->sizes as $size)
                                    @php $totalSizeQuantity += ($size->quantity * $size->pivot->total) @endphp
                                    <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                        {{ Str::plural($size->name) }}
                                    </span>
                                    @endforeach

                                    @if($purchaseOrderItem->quantity > $totalSizeQuantity)
                                    <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                        @if(($purchaseOrderItem->quantity - $totalSizeQuantity) > 1)
                                        Pieces
                                        @else
                                        Piece
                                        @endif
                                    </span>
                                    @endif
                                </td>

                                <td class="text-right">
                                    @php $totalSizeQuantity = 0 @endphp
                                    @foreach($purchaseOrderItem->sizes as $size)
                                    @php $totalSizeQuantity += ($size->quantity * $size->pivot->total) @endphp
                                    <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                        @money(($purchaseOrderItem->price * $size->quantity) ?? 0, 'PHP')
                                    </span>
                                    @endforeach

                                    @if($purchaseOrderItem->quantity > $totalSizeQuantity)
                                    <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                        @money(object_get($purchaseOrderItem, 'price', 0), 'PHP')
                                    </span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                        {{ $purchaseOrderItem->discount_rate }}%
                                    </span>
                                </td>

                                <td class="text-right">
                                    @php $totalSizeQuantity = 0 @endphp
                                    @foreach($purchaseOrderItem->sizes as $size)
                                    @php $totalSizeQuantity += ($size->quantity * $size->pivot->total) @endphp
                                    <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                        @money(($purchaseOrderItem->discounted_price * $size->quantity) ?? 0, 'PHP')
                                    </span>
                                    @endforeach

                                    @if($purchaseOrderItem->quantity > $totalSizeQuantity)
                                    <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                        @money($purchaseOrderItem->discounted_price ?? 0, 'PHP')
                                    </span>
                                    @endif
                                </td>

                                <td>
                                    <a class="btn btn-sm btn-clean text-primary"
                                        href="{{ route('purchaseOrderItems.comment', [$purchaseOrder->id, $purchaseOrderItem->id]) }}">
                                        {{ $purchaseOrderItem->remarks_count }}
                                    </a>
                                </td>
                                <td>{{ $purchaseOrderItem->state }}</td>
                                <td class="text-right">
                                    <div class="d-inline-flex">
                                        @if($purchaseOrderItem->state != $purchaseOrderItemStates['COMPLETED'])
                                        @if($purchaseOrderItem->state != $purchaseOrderItemStates['PENDING'])
                                        <a href="{{ route('purchaseOrderItems.edit', [$purchaseOrder->id, $purchaseOrderItem->id]) }}"
                                            class="btn btn-sm btn-clean btn-icon">
                                            <i class="la la-edit"></i>
                                        </a>

                                        <a class="btn btn-sm btn-clean"
                                            href="{{ route('purchaseOrderItems.comment', [$purchaseOrder->id, $purchaseOrderItem->id]) }}">
                                            <i class="la la-clock"></i>
                                        </a>
                                        @endif

                                        <form class="d-inline"
                                            action="{{ route('purchaseOrderItems.completed', [$purchaseOrder->id, $purchaseOrderItem->id]) }}"
                                            method="post">
                                            @csrf
                                            <button class="btn btn-sm btn-clean btn-icon" type="submit">
                                                <i class="la la-check"></i>
                                            </button>
                                        </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                    @if(method_exists($purchaseOrderItems, 'links'))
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
