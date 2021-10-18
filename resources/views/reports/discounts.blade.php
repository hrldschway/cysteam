@extends('layouts.admin')

@section('title', 'Discounts')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Overview</a>
</li>
@endsection
@section('showDateFilter', true)

@section('content')
<div class="row">
    {{-- Customer --}}
    <div class="col-xl-3">
        <div class="card card-custom  gutter-b">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="font-size-h3 font-weight-bolder">{{ $totalCustomer }}</div>
                        <div class="text-black-50 font-size-lg font-weight-bold">
                            @if($totalCustomer > 1) Customers @else Customer @endif
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="fa fa-users text-primary icon-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- Customer --}}
    {{-- Discounts --}}
    <div class="col-xl-3">
        <div class="card card-custom  gutter-b">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="font-size-h3 font-weight-bolder">@money($totalDiscount ?? 0, 'PHP')</div>
                        <div class="text-black-50 font-size-lg font-weight-bold">
                            Discounts
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="fa fa-tags text-warning icon-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- Discounts --}}
</div>

<div class="d-flex justify-content-end">
    <a class="btn btn-primary m-2 float-right" href="
    {{ route('reports.exportDiscounts', 
        ['filter' => $filter, 'start' => request()->start, 'end' => request()->end]) }}
        ">
        <i class="icon-xl la la-download"></i> Export
    </a>
</div>

<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Discounts
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="row justify-content-end">
            <div class="w-100">
                <form action="" method="GET">
                    <div class="form-group">
                        <div class="input-group">
                            <input type="text" class="form-control" name="searchQuery" value="{{ request()->searchQuery }}" placeholder="Search for..."/>

                            <input type="hidden" name="filter" value="{{ $filter }}">
                            <input type="hidden" name="start" value="{{ request()->start }}">
                            <input type="hidden" name="end" value="{{ request()->end }}">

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
                <div class="col-md-12">
                    <!--begin: Datatable-->
                    <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                        <thead>
                            <tr>
                                <th>Receipt Number</th>
                                <th>Customer</th>
                                <th>Employee</th>
                                <th>Amount</th>
                                <th>Receipt Date</th>
                            </tr>
                        </thead>

                        <tbody> 
                            @foreach($carts as $cart)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        <a href="{{ route('reports.receiptDetail', $cart->id) }}">{{ $cart->reference_number }}</a>
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            @if(isset($cart->customer))
                                                <div class="d-flex align-items-center">
                                                    <div>
                                                        <span class="text-dark-75 line-height-md d-block pb-2">
                                                            <a href="{{ route('customers.show', $cart->customer->id) }}">{{ $cart->customer->company }}</a>
                                                        </span>
                                                    </div>
                                                </div>
                                            @endif
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div>
                                                    <span class="text-dark-75 line-height-md d-block pb-2">
                                                        <a href="{{ route('users.show', $cart->user->id) }}">{{ $cart->user->name }}</a>
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div>
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            @money($cart->cartItems->sum('discount') ?? 0, 'PHP')
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div>
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ date('F j, Y H:i:s A', strtotime($cart->receipt_date)) }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                            @endforeach
                        </tbody>
                    </table>

                    @if(method_exists($carts, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $carts->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
