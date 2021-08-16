@extends('layouts.admin')

@section('title', 'Purchase Orders')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Purchase Orders</a>
    </li>
@endsection
@section('showDateFilter', true)

@section('content')
    <div class="row">
        <div class="col-xl-3">
            <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
                <div class="card-body">
                    <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">{{ $totalDuePurchaseOrder }}</span>
                    <span class="font-weight-bold text-muted  font-size-sm">
                        <a href="{{ route('purchaseOrders.dues') }}">
                            Due Purchase Orders
                        </a>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-xl-3">
            <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
                <div class="card-body">
                    <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">{{ $deliveryToday }}</span>
                    <span class="font-weight-bold text-muted  font-size-sm">
                        <a href="{{ route('purchaseOrders.delivery') }}">
                            Expected Delivery Today
                        </a>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-xl-3">
            <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
                <div class="card-body">
                    <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">{{ $totalPaidPurchaseOrder }}</span>
                    <span class="font-weight-bold text-muted  font-size-sm">
                        <a href="{{ route('purchaseOrders.paid') }}">
                            Paid Purchase Orders
                        </a>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-xl-3">
            <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
                <div class="card-body">
                    <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">{{ $totalPendingPurchaseOrder }}</span>
                    <span class="font-weight-bold text-muted  font-size-sm">
                        <a href="{{ route('purchaseOrders.pending') }}">
                            Pending Purchase Orders
                        </a>
                    </span>
                </div>
            </div>
        </div>
    </div>

    @livewire('purchase-orders.index')
@endsection
