@extends('layouts.admin')

@section('title', 'Purchase Requests')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Overview</a>
    </li>
@endsection

@section('content')
<div class="row">
    {{-- <div class="col-xl-3">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">{{ $numberOfGenerating }}</span>
                <span class="font-weight-bold text-muted  font-size-sm">
                    Number of Generating
                </span>
            </div>
        </div>
    </div> --}}
    <div class="col-xl-3">
        <div class="card card-custom  gutter-b">
          <div class="card-body">
              <div class="d-flex justify-content-between">
                    <div>
                        <div class="font-size-h3 font-weight-bolder">{{ $numberOfGenerating }}</div>
                        <div class="text-black-50 font-size-lg font-weight-bold">Number of Generating</div>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="flaticon-file text-success icon-2x"></i>
                    </div>
              </div>
          </div>
        </div>
      </div>

    {{-- <div class="col-xl-3">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">{{ $numberOfGenerated }}</span>
                <span class="font-weight-bold text-muted  font-size-sm">
                    Number of Generated PR
                </span>
            </div>
        </div>
    </div> --}}

    <div class="col-xl-3">
        <div class="card card-custom  gutter-b">
          <div class="card-body">
              <div class="d-flex justify-content-between">
                    <div>
                        <div class="font-size-h3 font-weight-bolder">{{ $numberOfGenerated }}</div>
                        <div class="text-black-50 font-size-lg font-weight-bold">Number of Generated PR</div>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="flaticon-interface-10 text-success icon-2x"></i>
                    </div>
              </div>
          </div>
        </div>
    </div>

    {{-- <div class="col-xl-3">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">{{ $numberOfReview }}</span>
                <span class="font-weight-bold text-muted  font-size-sm">
                    Number of For Review
                </span>
            </div>
        </div>
    </div> --}}

    <div class="col-xl-3">
        <div class="card card-custom  gutter-b">
          <div class="card-body">
              <div class="d-flex justify-content-between">
                    <div>
                        <div class="font-size-h3 font-weight-bolder">{{ $numberOfReview }}</div>
                        <div class="text-black-50 font-size-lg font-weight-bold">Number of For Review</div>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="flaticon-edit-1 text-success icon-2x"></i>
                    </div>
              </div>
          </div>
        </div>
    </div>

    {{-- <div class="col-xl-3">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">{{ $numberOfInProgress }}</span>
                <span class="font-weight-bold text-muted  font-size-sm">
                    Number of In Progress
                </span>
            </div>
        </div>
    </div> --}}

    <div class="col-xl-3">
        <div class="card card-custom  gutter-b">
          <div class="card-body">
              <div class="d-flex justify-content-between">
                    <div>
                        <div class="font-size-h3 font-weight-bolder">{{ $numberOfInProgress }}</div>
                        <div class="text-black-50 font-size-lg font-weight-bold">Number of In Progess</div>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="flaticon-graphic-1 text-success icon-2x"></i>
                    </div>
              </div>
          </div>
        </div>
    </div>

    {{-- <div class="col-xl-3">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">{{ $numberOfRejected }}</span>
                <span class="font-weight-bold text-muted  font-size-sm">
                    Number of Rejected 
                </span>
            </div>
        </div>
    </div> --}}

    <div class="col-xl-3">
        <div class="card card-custom  gutter-b">
          <div class="card-body">
              <div class="d-flex justify-content-between">
                    <div>
                        <div class="font-size-h3 font-weight-bolder">{{ $numberOfRejected }}</div>
                        <div class="text-black-50 font-size-lg font-weight-bold">Number of Rejected</div>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="flaticon2-cancel text-danger icon-2x"></i>
                    </div>
              </div>
          </div>
        </div>
    </div>
</div>
    @livewire('purchase-requests.index')
@endsection
