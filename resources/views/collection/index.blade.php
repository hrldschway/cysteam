@extends('layouts.admin')

@section('title', 'Collection')

@section('content')

<div class="row">
    {{-- Total Balance --}}
    <div class="col-xl-6">
        <!--begin::Stats Widget 29-->
        <div class="card card-custom bgi-no-repeat card-stretch gutter-b"
            style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg') }})">
            <!--begin::Body-->
            <div class="card-body">
                <i class="flaticon2-analytics-2 text-success"></i>
                <span
                    class="card-title font-weight-bolder text-dark-75 font-size-h2 mb-0 mt-6 d-block">@money($totalBalance ?? 0, 'PHP')</span>
                <span class="font-weight-bold text-muted font-size-sm">
                    {{-- <a href="{{ route('reports.receipts', ['filter' => request()->filter]) }}">Total Sales</a> --}}
                    Total Outstanding Balance
                </span>
            </div>
            <!--end::Body-->
        </div>
        <!--end::Stats Widget 29-->
    </div>
    {{-- Total Balance --}}

    {{-- Customers --}}
    <div class="col-xl-6">
        <!--begin::Stats Widget 29-->
        <div class="card card-custom bgi-no-repeat card-stretch gutter-b"
            style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg') }})">
            <!--begin::Body-->
            <div class="card-body">
                <i class="flaticon2-analytics-2 text-success"></i>
                <span
                    class="card-title font-weight-bolder text-dark-75 font-size-h2 mb-0 mt-6 d-block">{{ $customers->count() }}</span>
                <span class="font-weight-bold text-muted  font-size-sm">
                    {{-- <a href="{{ route('reports.salesByItem', ['filter' => request()->filter]) }}">Cost Of Sales</a> --}}
                    Total Customers
                </span>
            </div>
            <!--end::Body-->
        </div>
        <!--end::Stats Widget 29-->
    </div>
    {{-- Customers --}}
</div>


<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Recently Updated
            </h3>
        </div>
    </div>
    <!--end::Header-->
    <!--begin::Body-->
    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12">
                    @if ($collections->isNotEmpty())
                        <table class="table table-borderless table-vertical-center">
                            <thead>
                                <tr>
                                    <th class="p-0 min-w-200px"></th>
                                    <th class="p-0 min-w-100px"></th>
                                    <th class="p-0 min-w-100px"></th>
                                    <th class="p-0 min-w-125px"></th>
                                    <th class="p-0 min-w-110px"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($collections as $collection)
                                    <tr>
                                        <td class="pl-0">
                                            <a href="#" class="text-dark-75 font-weight-bolder text-hover-primary mb-1 font-size-lg">
                                                {{ $collection->customer->company }}
                                            </a>
                                            <div>
                                                <span class="text-muted font-weight-bold text-hover-primary">{{ $collection->customer->personnel_name }}</span>
                                            </div>
                                        </td>
                                        <td class="text-right">
                                            @if ($collection->is_payment == 0)
                                                <span class="label label-lg label-light-primary label-inline">Cash</span>
                                            @else 
                                                <span class="label label-lg label-light-success label-inline">Check</span>
                                            @endif
                                        </td>
                                        
                                        <td class="text-right">
                                            <span class="text-dark-75 font-weight-bolder d-block font-size-lg">@money($collection->amount ?? 0, 'PHP')</span>
                                            <span class="text-muted font-weight-bold">Amount Paid</span>
                                        </td>
                                        <td class="text-right">
                                            <span class="text-muted font-weight-500">{{ $collection->date }}</span>
                                        </td>
                                        <td class="text-right">
                                            @if ($collection->is_full == 0)
                                                <span class="text-dark-75 font-weight-bolder d-block font-size-lg">Partial Payment</span>
                                            @else 
                                                <span class="text-dark-75 font-weight-bolder d-block">Fully Paid</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif

                    @if(method_exists($collections, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $collections->appends(['customers_page' => $customers->currentPage()])->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>


<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Collections
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="row justify-content-end">
            <div class="w-100">
                <form action="" method="GET">
                    <div class="form-group">
                        <div class="input-group">
                            <input type="text" class="form-control" name="searchCustomer" value="{{ request()->searchCustomer }}" placeholder="Search for..."/>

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
                    @if ($customers->isNotEmpty())
                        <!--begin: Datatable-->
                        <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Customer</th>
                                    <th>Total Receivable</th>
                                    <th>Total Collection</th>
                                    <th>Balance</th>
                                    <th>Last Date Updated</th>
                                    <th></th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($customers as $customer)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="ml-3">
                                                <a href="{{ route('customers.show', $customer->id) }}">
                                                    {{ $customer->company }}
                                                </a>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-md d-block pb-2">
                                                    @money($customer->total_receivable ?? 0, 'PHP')
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-md d-block pb-2">
                                                    @money($customer->total_collection ?? 0, 'PHP')
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-md d-block pb-2">
                                                    @money($customer->total_receivable - $customer->total_collection ?? 0, 'PHP')
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-md d-block pb-2">
                                                    {{ date('F j, Y H:i:s A') }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="text-center">
                                        <div class="d-flex align-items-center d-inline">
                                            <div class="ml-3">
                                                <a href="{{ route('collections.create', $customer->id) }}" class="btn btn-sm btn-primary">
                                                    Collect
                                                </a>

                                                <a href="{{ route('collections.transaction', $customer->id) }}" class="btn btn-sm btn-primary">
                                                    Transactions
                                                </a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif


                    @if(method_exists($customers, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $customers->appends(['collections_page' => $collections->currentPage()])->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
