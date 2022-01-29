@extends('layouts.admin')

@section('title', 'Show Cart Item')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('truckings.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('truckings.show', $trucking->id) }}" class="text-primary">Trucking Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Cart Details</a>
    </li>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-12">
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
                        <div class="col-12">
                            <table
                                class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                                <tbody>
                                    {{-- Customer --}}
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Customer</span>
                                        </td>
                                        <td>
                                            <a href="{{ route('customers.show', $cart->customer->id) }}">
                                                @if (!empty($cart->customer->personnel_name))
                                                    {{ $cart->customer->personnel_name }} 
                                                    ({{ $cart->customer->company ?? $cart->customer->extension_name }})
                                                @else
                                                    {{ $cart->customer->company ?? $cart->customer->extension_name }} 
                                                @endif
                                                {{-- {{ $cart->customer->personnel_name }} ({{ $cart->customer->company }}) --}}
                                            </a>
                                        </td>
                                    </tr>
                                    {{-- Customer --}}

                                    {{-- Reference No. --}}
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted"> Reference No.</span>
                                        </td>
                                        <td>
                                            <a href="{{ route('reports.receiptDetail', $cart->id) }}">
                                                {{ $cart->reference_number }}
                                            </a>
                                        </td>
                                    </tr>
                                    {{-- Reference No. --}}
                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card card-custom">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label">
                        Cart Items
                    </h3>
                </div>
                <div class="col-5 pt-6">
                    <form action="" method="GET">
                        <div class="form-group">
                            <div class="input-group">
                                <input type="text" class="form-control" name="searchQuery"
                                    value="{{ request()->get('searchQuery') }}" placeholder="Search for..." />
    
                                <div class="input-group-append">
                                    <button class="btn btn-secondary" type="submit">Search</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="card-body">
                <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                    <div class="row">
                        <div class="col-md-12">
                            @if ($cartItems->isNotEmpty())
                                <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                    <thead>
                                        <tr>
                                            <th style="width:30%;">Item</th>
                                            <th class="text-center">Quantity</th>
                                            <th class="text-center">Total Sales</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($cartItems as $cartItem)
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="symbol symbol-50 symbol-light-success">
                                                            <div class="symbol-label font-size-h5">
                                                                {{ strToUpper(substr($cartItem->item->name, 0, 3)) }}
                                                            </div>
                                                        </div>
                                                        <div class="ml-3">
                                                            <a href="{{ route('items.show', $cartItem->item->id) }}">
                                                                {{ $cartItem->item->name }}
                                                            </a>
                                                        </div>
                                                    </div>
                                                </td>

                                                <td class="text-center">
                                                    {{ $cartItem->quantity }}
                                                </td>

                                                <td class="text-center">
                                                    @money($cartItem->total_amount ?? 0, 'PHP')
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                                <div class="d-flex justify-content-center">
                                    {{ $cartItems->links() }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
