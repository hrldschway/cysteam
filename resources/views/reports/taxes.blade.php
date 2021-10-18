@extends('layouts.admin')

@section('title', 'Receipts')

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
                        <div class="font-size-h3 font-weight-bolder">{{ $totalCustomers }}</div>
                        <div class="text-black-50 font-size-lg font-weight-bold">
                            @if($totalCustomers > 1) Customers @else Customer @endif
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
    {{-- Transaction --}}
    <div class="col-xl-3">
        <div class="card card-custom  gutter-b">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="font-size-h3 font-weight-bolder">{{ $totalTransactions }}</div>
                        <div class="text-black-50 font-size-lg font-weight-bold">
                            @if($totalTransactions > 1) Transactions @else Transaction @endif
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="fa fa-receipt text-info icon-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- Transaction --}}
    {{-- Total Vatable Sales --}}
    <div class="col-xl-3">
        <div class="card card-custom  gutter-b">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="font-size-h3 font-weight-bolder">@money($totalVatableSales ?? 0, 'PHP')</div>
                        <div class="text-black-50 font-size-lg font-weight-bold">
                            Total Vatable Sales
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="fa fa-percentage text-danger icon-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- Total Vatable Sales --}}
    {{-- Total VAT Amount --}}
    <div class="col-xl-3">
        <div class="card card-custom  gutter-b">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="font-size-h3 font-weight-bolder">@money($totalVatAmount ?? 0, 'PHP')</div>
                        <div class="text-black-50 font-size-lg font-weight-bold">
                            Total Vat Amount
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="fa fa-calculator text-warning icon-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- Total VAT Amount --}}
</div>

<div class="d-flex justify-content-end">
    <a class="btn btn-primary m-2 float-right" href="
    {{ route('reports.exportTaxes', 
        ['filter' => $filter, 'start' => request()->start, 'end' => request()->end]) }}
        ">
        <i class="icon-xl la la-download"></i> Export
    </a>
</div>

<!--begin::Card-->
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Taxes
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
                <div class="col-sm-12 table-responsive">
                    <!--begin: Datatable-->
                    <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline" id="kt_datatable">
                        <thead>
                            <tr>
                                <th>Receipt no.</th>
                                <th>Customer</th>
                                <th>Vatable Sales</th>
                                <th>Vat Amount</th>
                                <th>Receipt Date</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($carts as $cart)
                            <tr>
                                
                                <td>
                                    <a href="{{ route('reports.receiptDetail', $cart->id) }}">{{ $cart->reference_number }}</a>
                                </td>
                                
                                <td> 
                                    @if($cart->customer)
                                    <a href="{{ route('customers.show', $cart->customer->id) }}">{{ $cart->customer ? $cart->customer->company : "" }}</a>
                                    @endif
                                </td>
                                <td>@money($cart->vatable_sales ?? 0, 'PHP')</td>
                                <td>@money($cart->vat_amount ?? 0, 'PHP')</td>
                                <td>{{ date('F j, Y H:i:s A', strtotime($cart->receipt_date)) }}</td>
                                <td nowrap="">
                                    <a href="{{ route('reports.receiptDetail', $cart->id) }}" class="btn btn-sm btn-clean btn-icon" title="Edit details">
                                        <i class="la la-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>

                    </table>
                    <!--end: Datatable-->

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
<!--end::Card-->

@endsection
