@extends('layouts.admin')

@section('title', 'Inventory Valuation Statistics')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('inventories.valuation') }}" class="text-muted">
            Overview
        </a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Valuation Statistics</span>
    </li>
@endsection

@section('content')
    <div class="row">
        <div class="col-xl-3">
            <div class="card card-custom bgi-no-repeat gutter-b"
                style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg') }})">
                <div class="card-body">
                    <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">
                        @money($totalInventoryValue ?? 0, 'PHP')
                    </span>
                    <span class="font-weight-bold text-muted  font-size-sm">
                        Total Inventory Value
                    </span>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3">
            <div class="card card-custom bgi-no-repeat gutter-b"
                style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg') }})">
                <div class="card-body">
                    <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">
                        @money($totalRetailValue ?? 0, 'PHP')
                    </span>
                    <span class="font-weight-bold text-muted  font-size-sm">
                        Total Retail Value
                    </span>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3">
            <div class="card card-custom bgi-no-repeat gutter-b"
                style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg') }})">
                <div class="card-body">
                    <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">
                        @money($totalPotentialProfit ?? 0, 'PHP')
                    </span>
                    <span class="font-weight-bold text-muted  font-size-sm">
                        Potential Profit
                    </span>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3">
            <div class="card card-custom bgi-no-repeat gutter-b"
                style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg') }})">
                <div class="card-body">
                    <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">
                        {{ number_format($totalMargin, 2) }}%
                    </span>
                    <span class="font-weight-bold text-muted  font-size-sm">
                        Margin
                    </span>
                </div>
            </div>
        </div>
    </div>
@endsection
