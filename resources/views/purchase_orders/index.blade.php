@extends('layouts.admin')

@section('title', 'Purchase Orders')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Overview</a>
    </li>
@endsection

@section('content')
    <div class="row">
        <div class="col-xl-3">
            <div class="card card-custom  gutter-b">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="font-size-h3 font-weight-bolder">{{ $totalDuePurchaseOrder }}</div>
                            <div class="text-black-50 font-size-lg font-weight-bold">
                                <a href="{{ route('purchaseOrders.dues') }}">
                                    Due Purchase Orders
                                </a>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="flaticon-calendar-with-a-clock-time-tools text-warning icon-2x"></i>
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
                            <div class="font-size-h3 font-weight-bolder">{{ $deliveryToday }}</div>
                            <div class="text-black-50 font-size-lg font-weight-bold">
                                <a href="{{ route('purchaseOrders.delivery') }}">
                                    Expected Delivery Today
                                </a>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="flaticon2-calendar-2 text-info icon-2x"></i>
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
                            <div class="font-size-h3 font-weight-bolder">{{ $totalPaidPurchaseOrder }}</div>
                            <div class="text-black-50 font-size-lg font-weight-bold">
                                <a href="{{ route('purchaseOrders.paid') }}">
                                    Paid Purchase Orders
                                </a>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="flaticon2-check-mark text-success icon-2x"></i>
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
                            <div class="font-size-h3 font-weight-bolder">{{ $totalPendingPurchaseOrder }}</div>
                            <div class="text-black-50 font-size-lg font-weight-bold">
                                <a href="{{ route('purchaseOrders.pending') }}">
                                    Pending Purchase Orders
                                </a>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="flaticon-time-1 text-primary icon-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @livewire('purchase-orders.index')
@endsection
