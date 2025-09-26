@extends('layouts.admin')

@section('title', 'Show Cart Details')

@section('content')
    <div class="card-toolbar text-right m-2 offset-md-4 d-flex justify-content-end">
        @if ($cart->is_updated)
            <a href="{{ route('cart.generateReceipt', $cart->id) }}" class="btn btn-primary no-printme m-1">
                Generate Receipt
            </a>
        @endif

        <a href="{{ route('reports.receiptDetail', $cart->id) }}" class="btn btn-primary no-printme m-1">
            Open {{ $cart->is_paid && $cart->state == 'Completed' ? 'Receipt Details' : 'Sales Invoice' }}
        </a>
    </div>

    <!--begin::Card-->
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Cart Details
                </h3>
            </div>
        </div>
        <div class="card-body">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-6">
                        <!--begin: Datatable-->
                        <table
                            class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                            <tbody>
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted">Reference Number</span>
                                    </td>
                                    <td>
                                        {{ $cart->reference_number }}
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted">User</span>
                                    </td>
                                    <td>
                                        <a href="{{ route('users.show', $cart->user->id) }}">
                                            {{ $cart->user->name }}
                                        </a>
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted">Customer</span>
                                    </td>
                                    <td>
                                        @if ($cart->customer)
                                            <a href="{{ route('customers.show', $cart->customer->id) }}">
                                                {{ $cart->customer->company }}
                                            </a>
                                        @endif
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted">Payment Type</span>
                                    </td>
                                    <td>
                                        {{ $cart->payment_type }}
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted">Cash</span>
                                    </td>
                                    <td>
                                        @money($cart->cash ?? 0, 'PHP')
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted">Change</span>
                                    </td>
                                    <td>
                                        @money($cart->change ?? 0, 'PHP')
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted">Discount</span>
                                    </td>
                                    <td>
                                        @money($cart->discount ?? 0, 'PHP')
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted">Total Sales</span>
                                    </td>
                                    <td>
                                        @money($cart->total_sales ?? 0, 'PHP')
                                    </td>
                                </tr>

                            </tbody>
                        </table>
                        <!--end: Datatable-->
                    </div>
                    <div class="col-md-6">
                        <!--begin: Datatable-->
                        <table
                            class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                            <tbody>
                                <tr>
                                    <td style="width: 25%;">
                                        @if (config('company.tax'))
                                            <span class="text-muted">Vatable Sales</span>
                                        @else
                                            <span class="text-muted">Gross Sales</span>
                                        @endif
                                    </td>
                                    <td>
                                        @money($cart->vatable_sales ?? 0, 'PHP')
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted">Vat Amount</span>
                                    </td>
                                    <td>
                                        @money($cart->vat_amount ?? 0, 'PHP')
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted">Gross Profit</span>
                                    </td>
                                    <td>
                                        @money($cart->gross_profit ?? 0, 'PHP')
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted">Cost of Sales</span>
                                    </td>
                                    <td>
                                        @money($cart->cost_of_sales ?? 0, 'PHP')
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted">Is Paid</span>
                                    </td>
                                    <td>
                                        @if ($cart->is_paid)
                                            <i class="la la-check text-success"></i>
                                        @else
                                            <i class="la la-remove text-danger"></i>
                                        @endif
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted">Created At</span>
                                    </td>
                                    <td>
                                        {{ date('F j, Y H:i:s A', strtotime($cart->created_at)) }}
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted">Updated At</span>
                                    </td>
                                    <td>
                                        {{ date('F j, Y H:i:s A', strtotime($cart->updated_at)) }}
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Documents: </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('medias.show', ['carts', $cart->id]) }}" class="btn-link"> View
                                            Supporting Documents </a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <!--end: Datatable-->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--end::Card-->

    <!--begin::Card-->
    @if ($cart->refunds()->exists())
    <div class="w-100 d-flex justify-content-end mb-2">
        <a href="{{ route('cart.printRefundItems', $cart->id) }}" class="btn btn-primary no-printme m-1">
            Print Refund Items
        </a>
    </div>
    @endif
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label"> Items </h3>
            </div>
        </div>
        <div class="card-body">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-sm-12">
                        <!--begin: Datatable-->
                        <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline"
                            id="kt_datatable">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>Brand</th>
                                    <th class="text-center">Quantity</th>
                                    <th>UOM</th>
                                    <th class="text-center">Price</th>
                                    <th></th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach ($cart->cartItems as $cartItem)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if (method_exists($cartItem->item, 'thumbnails') && $cartItem->item->thumbnails()->isNotEmpty())
                                                    <img src="{{ $cartItem->item->thumbnails()->first()->thumbnail_url }}"
                                                        class="img-thumbnail text-center" style="height: 50px">
                                                @else
                                                    <div class="symbol symbol-50 symbol-light-success">
                                                        <div class="symbol-label font-size-h5">
                                                            {{ strToUpper(substr($cartItem->item->name, 0, 3)) }}
                                                        </div>
                                                    </div>
                                                @endif
                                                <div class="ml-3">
                                                    <a href="{{ route('items.show', $cartItem->item->id) }}"
                                                        class="line-height-sm d-block pb-2">
                                                        {{ $cartItem->item->name }}
                                                    </a>
                                                </div>
                                            </div>
                                        </td>

                                        @if ($cartItem->item->brand)
                                            <td>
                                                <a href="{{ route('brands.show', $cartItem->item->brand->id) }}">
                                                    {{ $cartItem->item->brand->name }}
                                                </a>
                                            </td>
                                        @else
                                            <td>No Brand</td>
                                        @endif
                                        <td class="text-center">
                                            @foreach ($cartItem->sizes as $size)
                                                <span class="line-height-sm d-block pt-3 pb-3">
                                                    {{ round($size->pivot->total, 3) }}
                                                </span>
                                            @endforeach
                                            @if ($cartItem->quantity_by_piece)
                                                <span class="line-height-sm d-block pt-3 pb-3">
                                                    {{ $cartItem->quantity_by_piece }}
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @foreach ($cartItem->sizes as $size)
                                                <a href="{{ route('sizes.show', $size->id) }}"
                                                    class="line-height-sm d-block pt-3 pb-3">
                                                    {{ $size->unit_of_measurement }}
                                                </a>
                                            @endforeach
                                            @if ($cartItem->quantity_by_piece)
                                                <span class="line-height-sm d-block pt-3 pb-3">
                                                    PC
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @foreach ($cartItem->sizes as $size)
                                                <span class="line-height-sm d-block pt-3 pb-3">
                                                    @if ($cartItem->price_markup_amount)
                                                        <div>
                                                            @money($cartItem->price_with_tax * $size->quantity ?? 0, 'PHP')
                                                            + @money($cartItem->price_markup_amount * $size->quantity ?? 0, 'PHP')
                                                            ({{ $cartItem->price_markup_percentage }}%)
                                                        </div>
                                                        <div class="mt-2">
                                                            = @money($cartItem->taxed_price_with_markup_amount * $size->quantity ?? 0, 'PHP')
                                                        </div>
                                                    @else
                                                        @money($cartItem->taxed_price_with_markup_amount * $size->quantity ?? 0, 'PHP')
                                                    @endif
                                                </span>
                                            @endforeach
                                            @if ($cartItem->quantity_by_piece)
                                                <span class="line-height-sm d-block pt-3 pb-3">
                                                    @if ($cartItem->price_markup_amount)
                                                        <div>
                                                            @money($cartItem->price_with_tax * $cartItem->quantity_by_piece ?? 0, 'PHP')
                                                            + @money($cartItem->price_markup_amount * $cartItem->quantity_by_piece ?? 0, 'PHP')
                                                            ({{ $cartItem->price_markup_percentage }}%)
                                                        </div>
                                                        <div class="mt-2">
                                                            = @money($cartItem->taxed_price_with_markup_amount * $cartItem->quantity_by_piece ?? 0, 'PHP')
                                                        </div>
                                                    @else
                                                        @money($cartItem->taxed_price_with_markup_amount * $cartItem->quantity_by_piece ?? 0, 'PHP')
                                                    @endif
                                                </span>
                                            @endif
                                        </td>
                                        <td class="text-right">
                                            @if ($cartItem->quantity > 0)
                                                <a class="btn btn-primary"
                                                    href="{{ route('cart.adjustment', [$cart->id, $cartItem->id]) }}">Refund</a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>

                        </table>
                        <!--end: Datatable-->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--end::Card-->
@endsection
