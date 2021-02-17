@extends('layouts.admin')

@section('title', 'Create Customer')

@section('content')
<div class="row">
    <div class="col-xl-4">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                {{-- <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">{{ $totalDuePurchaseOrder }}</span> --}}
                <span class="font-weight-bold text-muted  font-size-sm">
                        Total Customers
                </span>
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                {{-- <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">{{ $deliveryToday }}</span> --}}
                <span class="font-weight-bold text-muted  font-size-sm">
                    Total Customer Indebted
                </span>
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                {{-- <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">{{ $totalPaidPurchaseOrder }}</span> --}}
                <span class="font-weight-bold text-muted  font-size-sm">
                        Total Customer who had a transaction for 30days
                </span>
            </div>
        </div>
    </div>
</div>
@include('customer.index-card')

@endsection
