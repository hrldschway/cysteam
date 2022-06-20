@extends('layouts.admin')

@section('title', 'Receipts')

@section('content')

<div class="subheader py-2 py-lg-6  subheader-solid " id="kt_subheader">
    <div class=" container-fluid  d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
          <div class="input-group col-4">
                <a href="{{ route('receipts.index', ['receipt_type' => 'all', 'filter' => $filter, 'start' => request()->start, 'end' => request()->end]) }}" class="btn btn-light-primary font-weight-bold mr-2 form-control menu-all-si-dr text-nowrap">All</a>
                <a href="{{ route('receipts.index', ['receipt_type' => 'si', 'filter' => $filter, 'start' => request()->start, 'end' => request()->end]) }}" class="btn btn-light-primary font-weight-bold mr-2 form-control menu-all-si-dr text-nowrap">SI Number</a>
                <a href="{{ route('receipts.index', ['receipt_type' => 'dr', 'filter' => $filter, 'start' => request()->start, 'end' => request()->end]) }}" class="btn btn-light-primary font-weight-bold mr-2 form-control menu-all-si-dr text-nowrap">DR Number</a>
            </div>

        <x-date-filter :filter="$filter"/>

    </div>
</div>
<div class="row">
    <div class="col-xl-3">
        <div class="card card-custom  gutter-b">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="font-size-h3 font-weight-bolder">{{ $totalCustomersCount }}</div>
                        <div class="text-black-50 font-size-lg font-weight-bold">
                            @if($totalCustomersCount > 1) Customers @else Customer @endif
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="fa fa-users text-primary icon-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3">
        <div class="card card-custom  gutter-b">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="font-size-h3 font-weight-bolder">{{ $totalCartsCount }}</div>
                        <div class="text-black-50 font-size-lg font-weight-bold">
                            @if($totalCartsCount > 1) Transactions @else Transaction @endif
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="fa fa-receipt text-info icon-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3">
        <div class="card card-custom  gutter-b">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="font-size-h3 font-weight-bolder">{{ $totalEmployeesCount }}</div>
                        <div class="text-black-50 font-size-lg font-weight-bold">
                            @if($totalEmployeesCount > 1) Employees @else Employee @endif
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="fa fa-user-tie text-warning icon-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3">
        <div class="card card-custom  gutter-b">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="font-size-h3 font-weight-bolder">@money($totalSales ?? 0, 'PHP')</div>
                        <div class="text-black-50 font-size-lg font-weight-bold">
                            Total Sales
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="fa fa-money-bill-alt text-success icon-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="d-flex justify-content-end">
    <a class="btn btn-primary m-2 float-right" href="{{ route('reports.export', 
        ['receipt_type' => request()->receipt_type, 'filter' => $filter, 'start' => request()->start, 'end' => request()->end]) }}">
        <i class="icon-xl la la-download"></i> Export
    </a>
</div>

<!--begin::Card-->
<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Receipts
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
                <div class="col-sm-12  table-responsive">
                    <!--begin: Datatable-->
                    <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline" id="kt_datatable">
                        <thead>
                            <tr>
                                <th>Receipt no.</th>
                                <th>SR/DR No.</th>
                                <th>Date</th>
                                <th>Employee</th>
                                <th>Customer</th>
                                <th>Total Sales</th>
                                <th>Payment Type</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($carts as $cart)
                            <tr>
                                <td>
                                    {{ $cart->reference_number }}
                                </td>
                                <td>
                                    @if ($cart->si_number)
                                        {{ $cart->si_number }}
                                    @elseif ($cart->dr_number)
                                        {{ $cart->dr_number }}
                                    @else
                                        No DR/SR No. attached
                                    @endif
                                </td>
                                <td>{{ $cart->receipt_date }}</td>
                                <td>
                                    @if ($cart->salesman)
                                         <a href="{{ route('users.show', $cart->salesman->id) }}">{{ $cart->salesman->name }}</a>
                                    @else
                                         <a href="{{ route('users.show', $cart->user->id) }}">{{ $cart->user->name }}</a>
                                    @endif
                                </td>
                                <td>
                                    @if($cart->customer)
                                    <a href="{{ route('customers.show', $cart->customer->id) }}">{{ $cart->customer ? $cart->customer->company : "" }}</a>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @money($cart->total_sales ?? 0, 'PHP')

                                        @if ($cart->paymentAmountDetails->isNotEmpty())
                                            <button onclick="Livewire.emit('openModal', 'modal.payment.payment-amount-details', {{ json_encode(['cartId' => $cart->id]) }})"
                                                wire:key="cart-{{ $cart->id }}-amount-details"
                                                class="ml-1">
                                                <i class="las la-external-link-square-alt text-primary icon-lg"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                                <td>{{ $cart->payment_type }}</td>
                                <td nowrap="">
                                    @can('carts_show')
                                        <a href="{{ route('reports.receiptDetail', $cart->id) }}" class="btn btn-sm btn-clean btn-icon" title="View details">
                                            <i class="la la-eye"></i>
                                        </a>
                                    @endcan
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
