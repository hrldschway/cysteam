@extends('layouts.admin')

@section('title', 'Deliveries')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-primary">Deliveries</a>
    </li>
@endsection

@section('content')

<div class="row">
    {{-- Total Delivered Delivery --}}
    <div class="col-xl-4">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">{{ $totalDeliveredDelivery }}</span>
                <span class="font-weight-bold text-muted  font-size-sm">
                    Delivered
                </span>
            </div>
        </div>
    </div>
    {{-- Total Delivered Delivery --}}

    {{-- Total Pending Delivery --}}
    <div class="col-xl-4">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">{{ $totalPendingDelivery }}</span>
                <span class="font-weight-bold text-muted  font-size-sm">
                    Pending
                </span>
            </div>
        </div>
    </div>
    {{-- Total Pending Delivery --}}

    {{-- Total Overdue Delivery --}}
    <div class="col-xl-4">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">{{ $totalOverdueDelivery }}</span>
                <span class="font-weight-bold text-muted  font-size-sm">
                    Overdue
                </span>
            </div>
        </div>
    </div>
    {{-- Total Overdue Delivery --}}
</div>

@livewire('deliveries.delivery-list')

@endsection
