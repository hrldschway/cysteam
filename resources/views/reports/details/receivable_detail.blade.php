@extends('layouts.admin')

@section('title', 'Collectable Details')

@section('content')

<div class="row">
    <div class="col-lg-12">
        <a class="btn btn-primary font-weight-bolder m-2 float-right" href="{{ route('reports.collectReceivableForm', $cart->id) }}">
            <i class="icon-xl la la-remove"></i> Collect
        </a>
    </div>

    {{-- Receivable Details --}}
    <div class="col-lg-12">
        <div class="card card-custom mb-10">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label">
                        Receivable Details
                    </h3>
                </div>
            </div>
            <div class="card-body">
                <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                    <div class="row">
                        <div class="col-sm-12">

                            <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                                <tbody>
                                    {{-- Name --}}
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Customer</span>
                                        </td>
                                        <td>
                                            @if($cart->customer)
                                                <a href="{{ route('customers.show', $cart->customer->id) }}">{{ $cart->customer ? $cart->customer->company : "" }}</a>
                                            @endif
                                        </td>
                                    </tr>
                                    {{-- Name --}}

                                    @if($cart->reference_number)
                                    {{-- Reference Number --}}
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Reference Number</span>
                                        </td>
                                        <td>
                                            <a href="{{ route('reports.receiptDetail', $cart->id) }}">{{ $cart->reference_number }}</a>
                                        </td>
                                    </tr>
                                    {{-- Reference Number --}}
                                    @endif

                                    {{-- Description --}}
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Description</span>
                                        </td>
                                        <td>
                                            {{ $cart->description }}
                                        </td>
                                    </tr>
                                    {{-- Description --}}

                                    {{-- Total Amount --}}
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Total Amount</span>
                                        </td>
                                        <td>
                                            @money($cart->total_sales ?? 0, 'PHP')
                                        </td>
                                    </tr>
                                    {{-- Total Amount --}}

                                    {{-- Payment Type --}}
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Payment Type</span>
                                        </td>
                                        <td>
                                            {{ $cart->payment_type }}
                                        </td>
                                    </tr>
                                    {{-- Payment Type --}}

                                    {{-- Paid Status --}}
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Paid Status</span>
                                        </td>
                                        <td>
                                            @if($cart->is_paid)
                                                <i class="la la-check text-success"></i>
                                            @else
                                                <i class="la la-remove text-danger"></i>
                                            @endif
                                        </td>
                                    </tr>
                                    {{-- Paid Status --}}

                                </tbody>
                            </table>

                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Cart Items --}}
        <div class="card card-custom mb-10">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label">
                        Collectable Items
                    </h3>
                </div>
            </div>

            <div class="card-body">

                <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                    <div class="row">
                        <div class="col-md-12">
                            @if($cart->cartItems->isNotEmpty())
                                <!--begin: Datatable-->
                                <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                    <thead>
                                        <tr>
                                            <th style="width: 25%;">Medicine</th>
                                            <th>Brand</th>
                                            <th>Quantity</th>
                                            <th>Price</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach($cart->cartItems()->paginate(15) as $cartItem)
                                            <tr>
                                                <td style="width: 50%">
                                                    @if($cartItem->medicine)
                                                        <div class="d-flex align-items-center">
                                                            @if ($cartItem->medicine->thumbnails()->isNotEmpty())
                                                                <img src="{{ Storage::url($cartItem->medicine->thumbnails()->first()->id . '/conversions/thumbnail/' . $cartItem->medicine->thumbnails()->first()->file_name) }}" class="img-thumbnail text-center"  style="height: 60px" alt="">
                                                            @else
                                                                <div class="symbol symbol-60 symbol-light-success">
                                                                    <div class="symbol-label font-size-h5">
                                                                        {{ strToUpper(substr($cartItem->medicine->name, 0, 3)) }}
                                                                    </div>
                                                                </div>
                                                            @endif

                                                            <div class="ml-3">
                                                                <span class="text-dark-75 line-height-md d-block pb-2">
                                                                    {{ $cartItem->medicine->name }}
                                                                </span>
                                                            </div>
                                                        </div>
                                                    @else
                                                        <div class="d-flex align-items-center">
                                                            <div class="ml-3">
                                                                <span class="text-dark-75 line-height-md d-block pb-2">
                                                                    No Medicine
                                                                </span>
                                                            </div>
                                                        </div>
                                                    @endif
                                                </td>

                                                <td style="width: 25%">
                                                    <div class="d-flex align-items-center">
                                                        @if ($cartItem->medicine->brand)
                                                            <div class="ml-3">
                                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                                    <a href="{{ route('brands.show', $cartItem->medicine->brand->id) }}">{{ $cartItem->medicine->brand->name }}</a>
                                                                </span>
                                                            </div>
                                                        @else
                                                            <div class="d-flex align-items-center">
                                                                <div class="ml-3">
                                                                    <span class="text-dark-75 line-height-md d-block pb-2">
                                                                        No Brand
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        @endif
                                                    </div>
                                                </td>

                                                <td style="width: 25%">
                                                    <div class="d-flex align-items-center">
                                                        <div class="ml-3">
                                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                                {{ $cartItem->quantity }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                </td>

                                                <td style="width: 25%">
                                                    <div class="d-flex align-items-center">
                                                        <div class="ml-3">
                                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                                @money($cartItem->price ?? 0, 'PHP')
                                                            </span>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                <!--end: Datatable-->
                            @endif

                            @if(method_exists($cart->cartItems, 'links'))
                                <div class="d-flex justify-content-center">
                                    {{ $cart->cartItems->links() }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        {{-- Cart Items --}}
    </div>
    {{-- Receivable Details --}}
</div>

@endsection
