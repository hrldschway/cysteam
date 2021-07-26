@extends('layouts.admin')

@section('title', 'Purchase Requests')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Purchase Requests</a>
    </li>
@endsection

@section('content')
<div class="row">
    <div class="col-xl-3">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">{{ $numberOfGenerating }}</span>
                <span class="font-weight-bold text-muted  font-size-sm">
                    Number of Generating
                </span>
            </div>
        </div>
    </div>

    <div class="col-xl-3">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">{{ $numberOfGenerated }}</span>
                <span class="font-weight-bold text-muted  font-size-sm">
                    Number of Generated PR
                </span>
            </div>
        </div>
    </div>

    <div class="col-xl-3">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">{{ $numberOfReview }}</span>
                <span class="font-weight-bold text-muted  font-size-sm">
                    Number of For Review
                </span>
            </div>
        </div>
    </div>

    <div class="col-xl-3">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">{{ $numberOfInProgress }}</span>
                <span class="font-weight-bold text-muted  font-size-sm">
                    Number of In Progress
                </span>
            </div>
        </div>
    </div>

    <div class="col-xl-3">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">{{ $numberOfRejected }}</span>
                <span class="font-weight-bold text-muted  font-size-sm">
                    Number of Rejected 
                </span>
            </div>
        </div>
    </div>
</div>
    @livewire('purchase-requests.index')
@endsection
