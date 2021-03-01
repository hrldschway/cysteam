@extends('layouts.admin')

@section('title', 'Customers')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-primary">Customers</a>
    </li>
@endsection

@section('content')
<div class="row">
    <div class="col-xl-4">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">{{ $totalCustomerCounts }}</span>
                <span class="font-weight-bold text-muted  font-size-sm">
                        Total Customers
                </span>
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">{{ $totalCustomerIndebted }}</span>
                <span class="font-weight-bold text-muted  font-size-sm">
                    Total Customer Indebted
                </span>
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">{{ $totalCustomerTransactions }}</span>
                <span class="font-weight-bold text-muted  font-size-sm">
                        Total Customer who had a transaction within 30days
                </span>
            </div>
        </div>
    </div>
</div>
@include('customer.index-card')

@endsection
