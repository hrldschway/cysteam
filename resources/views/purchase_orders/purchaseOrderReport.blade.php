@extends('layouts.admin')

@section('title', 'Purchase Order Report')

@section('breadcrumb-items')
    <div class="flex no-printme">
        <li class="breadcrumb-item">
            <a href="{{ route('purchaseOrders.show', $purchaseOrder->id) }}" class="text-primary">Purchase Order Details</a>
        </li>
        <li class="breadcrumb-item">
            <a class="text-muted">Purchase Order Report</a>
        </li>
    </div>
@endsection

@section('content')
    <div class="w-100 d-flex justify-content-end">
        <x-font-family />
    </div>
    <div class="DefaultClass" id="font">
        <div class="card card-custom">
            <div class="card-body">
                <!-- begin: Invoice-->
                <div class="printme">
                    <h1 class="text-center" style="font-weight: 600; letter-spacing: 2px">Purchase Order Report</h1>
                </div>
                <div class="d-flex justify-content-between">
                    <div class=" d-flex justify-content-between">
                        <div class="d-flex flex-col justify-content-between">
                            <span class="text-left font-weight-bold text-xl">Purchase Order No:</span>
                            <span class="text-left font-weight-bold text-xl">Name:</span>
                        </div>

                        <div class="d-flex flex-col justify-content-between">
                            <span class="text-right text-xl text-center">{{ $purchaseOrder->purchase_order_no }}</span>
                            <span class="text-right text-xl text-center">{{ $purchaseOrder->name }}</span>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between mt-5">
                    <span class="text-xl font-medium">Purchase Order Item</span>
                </div>
                <div class="col-12 border border-dark mt-4 rounded">
                    <table class="table">
                        <thead>
                            <tr>
                                <th class="text-left">Item </th>
                                <th class="text-center">Unit Of Measurement</th>
                                <th class="text-center">Ordered Quantity</th>
                                <th class="text-center">Received Quantity</th>
                                <th class="text-center">Price</th>
                                <th class="text-center">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($purchaseOrder->purchaseOrderItems as $purchaseOrderItem)
                                <tr>
                                    <td class="align-middle">
                                        <div class="d-flex align-items-center">
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-1">
                                                    {{ $purchaseOrderItem->item->name }}
                                                    </a>
                                                </span>
                                                @if ($purchaseOrderItem->item->brand)
                                                    <span
                                                        class="label label-sm label-light-gray label-inline text-truncate">
                                                        {{ object_get($purchaseOrderItem->item->brand, 'name', null) }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </td>

                                    <td class="align-middle">
                                        <div class="text-center">
                                            @foreach ($purchaseOrderItem->sizes as $size)
                                                <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                    <span class="form-control border-0 flex-fill">
                                                        {{ $size->unit_of_measurement }}
                                                    </span>
                                                </span>
                                            @endforeach

                                            @if ($purchaseOrderItem->piece_quantity)
                                                <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                    <span class="form-control border-0 flex-fill">
                                                        PC
                                                    </span>
                                                </span>
                                            @endif
                                        </div>
                                    </td>

                                    <td class="align-middle">
                                        <div class="text-center">
                                            @foreach ($purchaseOrderItem->sizes as $size)
                                                <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                    <span class="form-control border-0 flex-fill">
                                                        {{ round($size->pivot->total, 3) }}
                                                    </span>
                                                </span>
                                            @endforeach

                                            @if ($purchaseOrderItem->piece_quantity)
                                                <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                    <span class="form-control border-0 flex-fill">
                                                        {{ $purchaseOrderItem->piece_quantity }}
                                                    </span>
                                                </span>
                                            @endif
                                        </div>
                                    </td>

                                    <td>
                                        <div class="text-center">
                                            @foreach ($purchaseOrderItem->receiptEntry->sizes as $size)
                                                <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                    <span class="form-control border-0 flex-fill">
                                                        {{ round(object_get($size->pivot, 'total', 0), 3) }}
                                                    </span>
                                                </span>
                                            @endforeach

                                            @if ($purchaseOrderItem->receiptEntry->piece_quantity)
                                                <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                    <span class="form-control border-0 flex-fill">
                                                        {{ $purchaseOrderItem->receiptEntry->piece_quantity }}
                                                    </span>
                                                </span>
                                            @endif
                                        </div>
                                    </td>

                                    <td>
                                        @php
                                            $discountedPrice = $purchaseOrderItem->price;
                                            if (isset($purchaseOrderItem->supplierItem->supplierItemDiscounts)) {
                                                foreach ($purchaseOrderItem->supplierItem->supplierItemDiscounts as $supplierItemDiscount) {
                                                    if ($supplierItemDiscount->is_percentage) {
                                                        $discountedPrice = $discountedPrice - $discountedPrice * ($supplierItemDiscount->discount / 100);
                                                    } else {
                                                        $discountedPrice = $discountedPrice - $supplierItemDiscount->discount;
                                                    }
                                                }
                                            }
                                        @endphp

                                        <div class="text-right">
                                            @foreach ($purchaseOrderItem->sizes as $size)
                                                <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                    <span class="form-control border-0 flex-fill">
                                                        @money($discountedPrice * $size->quantity ?? 0, 'PHP')
                                                    </span>
                                                </span>
                                            @endforeach

                                            @if ($purchaseOrderItem->piece_quantity)
                                                <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                    <span class="form-control border-0 flex-fill">
                                                        @money($discountedPrice * $purchaseOrderItem->piece_quantity, 'PHP')
                                                    </span>
                                                </span>
                                            @endif
                                        </div>
                                    </td>

                                    <td>
                                        <div class="text-right">
                                            @foreach ($purchaseOrderItem->receiptEntry->sizes as $size)
                                                <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                    <span class="form-control border-0 flex-fill">
                                                        @money($purchaseOrderItem->receiptEntry->final_unit_price * $size->total_quantity ?? 0, 'PHP')
                                                    </span>
                                                </span>
                                            @endforeach

                                            @if ($purchaseOrderItem->receiptEntry->piece_quantity)
                                                <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                    <span class="form-control border-0 flex-fill">
                                                        @money($purchaseOrderItem->receiptEntry->final_unit_price * $purchaseOrderItem->receiptEntry->piece_quantity ?? 0, 'PHP')
                                                    </span>
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-end align-items-center mt-5 mr-10">
                    <div class="d-flex p-2 border-right border-info ">
                        <h4 class="text-xl font-weight-bold text-muted">Total Ordered Amount:</h4>
                        <h4 class="text-xl ml-5">@money($purchaseOrder->total_ordered_amount ?? 0, 'PHP')</h4>
                    </div>
                    <div class="d-flex p-2">
                        <h4 class="text-xl font-weight-bold text-muted">Total Received Amount:</h4>
                        <h4 class="text-xl ml-5">@money($purchaseOrder->total_amount ?? 0, 'PHP')</h4>
                    </div>
                </div>
                <!-- end: Invoice-->
            </div>
        </div>
    </div>

    <!--end::Card-->
    <!-- begin: Invoice action-->
    <div class="row justify-content-center py-8 px-8 py-md-10 px-md-0 no-printme">
        <div class="col-md-12">
            <button type="button" class="btn btn-primary font-weight-bold float-right mr-2" onclick="window.print();"><i
                    class="icon-xl la la-receipt"></i> Print</button>
        </div>
    </div>
    <!-- end: Invoice action-->
@endsection
