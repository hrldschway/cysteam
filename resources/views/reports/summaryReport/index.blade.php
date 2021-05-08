@extends('layouts.admin')

@section('title', 'Sales By Item')

@section('content')
<div class="row">
    {{-- Salespersons --}}
    <div class="col-xl-3">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">{{ $totalGrossProfit }}</span>
                <span class="font-weight-bold text-muted  font-size-sm">
                    Total Sales by Salespersons
                </span>
            </div>
        </div>
    </div>
    {{-- Salespersons --}}
    {{-- Principals --}}
    <div class="col-xl-3">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block"></span>
                <span class="font-weight-bold text-muted  font-size-sm">
                    Total Sales of Principals 
                </span>
            </div>
        </div>
    </div>
    {{-- Principals --}}
    {{-- Items --}}
    <div class="col-xl-3">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block"></span>
                <span class="font-weight-bold text-muted  font-size-sm">
                    Total Sales of Items 
                </span>
            </div>
        </div>
    </div>
    {{-- Items --}}
    {{-- Channels --}}
    <div class="col-xl-3">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block"></span>
                <span class="font-weight-bold text-muted  font-size-sm">
                    Total Sales of Channels
                </span>
            </div>
        </div>
    </div>
    {{-- Channels --}}
    {{-- Areas --}}
    <div class="col-xl-3">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block"></span>
                <span class="font-weight-bold text-muted  font-size-sm">
                    Total Sales of Areas 
                </span>
            </div>
        </div>
    </div>
    {{-- Areas--}}
    {{-- Receipts --}}
    <div class="col-xl-3">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block"></span>
                <span class="font-weight-bold text-muted  font-size-sm">
                    Total Sales of Receipts 
                </span>
            </div>
        </div>
    </div>
    {{-- Receipts --}}
</div>

@endsection