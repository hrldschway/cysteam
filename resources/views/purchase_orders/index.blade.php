@extends('layouts.admin')

@section('title', 'Purchase Orders')

@section('content')

<div class="subheader py-2 py-lg-6  subheader-solid " id="kt_subheader">
    <div class=" container-fluid  d-flex align-items-center justify-content-between flex-wrap flex-sm-nowrap">
        <!--begin::Info-->
        <div class="d-flex align-items-center flex-wrap mr-2">

            <!--begin::Page Title-->
            <h5 class="text-dark font-weight-bold mt-2 mb-2 mr-5">Filter</h5>
            <!--end::Page Title-->

            <!--begin::Action-->
            <div class="subheader-separator subheader-separator-ver mt-2 mb-2 mr-4 bg-gray-200"></div>

            @foreach($purchaseOrderStates as $purchaseOrderState)
                <a href="{{ route('purchaseOrders.index', strtolower(str_replace(' ', '-', $purchaseOrderState))) }}" class="@if($state == $purchaseOrderState) btn btn-success @else text-muted @endif font-weight-bold mr-4">
                    {{ $purchaseOrderState }}
                </a>
            @endforeach

        </div>
        <!--end::Info-->

    </div>
</div>

<div class="card card-custom mb-10 mt-5">
    <div class="card-body">
        <div class="row m-0">
            <div class="col bg-light-danger px-6 py-8 rounded-xl mr-7">
                <div class="d-flex">
                    <span class="text-danger font-weight-bolder font-size-h3 mt-3"><i class="flaticon-event-calendar-symbol icon-2x text-danger mr-3"></i>{{ $totalDuePurchaseOrder }}</span>
                </div>
                <a href="{{ route('purchaseOrders.dues') }}" class="text-danger font-weight-bold font-size-h6">Due Purchase Orders</a>
            </div>

            <div class="col bg-light-warning px-6 py-8 rounded-xl mr-7">
                <div class="d-flex">
                    <span class="text-warning font-weight-bolder font-size-h3 mt-3"><i class="fas fa-truck icon-2x text-warning mr-3"></i>{{ $deliveryToday }}</span>
                </div>
                <a href="{{ route('purchaseOrders.delivery') }}" class="text-warning font-weight-bold font-size-h6">Expected Delivery Today</a>
            </div>

            <div class="col bg-light-success px-6 py-8 rounded-xl mr-7">
                <div class="d-flex">
                    <span class="text-success font-weight-bolder font-size-h3 mt-3"><i class="far fa-calendar-check icon-2x text-success mr-3"></i>{{ $totalPaidPurchaseOrder }}</span>
                </div>
                <a href="{{ route('purchaseOrders.paid') }}" class="text-success font-weight-bold font-size-h6 mt-2">Paid Purchase Orders</a>
            </div>

            <div class="col bg-light-primary px-6 py-8 rounded-xl">
                <div class="d-flex">
                    <span class="text-primary font-weight-bolder font-size-h3 mt-3"><i class="far fa-clock icon-2x text-primary mr-3"></i>{{ $totalPendingPurchaseOrder }}</span>
                </div>
                <a href="{{ route('purchaseOrders.pending') }}" class="text-primary font-weight-bold font-size-h6 mt-2">Pending Purchase Orders</a>
            </div>
        </div>
    </div>
</div>

<div class="card card-custom mb-10 mt-5">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Purchase Order
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="row justify-content-end">
            <div class="w-100">
                <form action="" method="GET">
                    <div class="form-group">
                        <div class="input-group">
                            <input type="text" class="form-control" name="searchPurchaseOrder" value="{{ request()->searchPurchaseOrder }}" placeholder="Search for..."/>
                            <div class="input-group-append">
                                <button class="btn btn-secondary" type="submit">Search</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12">
                    <!--begin: Datatable-->
                    <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                        <thead>
                            <tr>
                                <th>Supplier</th>
                                <th>Purchase Order No.</th>
                                <th>Name</th>
                                <th>Total Amount</th>
                                <th>Terms</th>
                                <th>State</th>
                                <th style="width: 13%;"></th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($purchaseOrders as $purchaseOrder)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="symbol symbol-50 symbol-light-success">
                                            <div class="symbol-label font-size-h5">
                                                {{ strToUpper(substr($purchaseOrder->supplier->name, 0, 3)) }}
                                            </div>
                                        </div>
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    <a href="{{ route('suppliers.show', $purchaseOrder->supplier->id) }}">
                                                        {{ $purchaseOrder->supplier->name }}
                                                    </a>
                                                </span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ $purchaseOrder->purchase_order_no }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ $purchaseOrder->name }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    @money($purchaseOrder->total_amount ?? 0, 'PHP')
                                                </span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ $purchaseOrder->terms }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ $purchaseOrder->state }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-right">
                                        <a href="{{ route('purchaseOrders.show', $purchaseOrder->id) }}" class="btn btn-sm btn-clean btn-icon">
                                            <i class="la la-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <!--end: Datatable-->
                    
                    @if(method_exists($purchaseOrders, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $purchaseOrders->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
