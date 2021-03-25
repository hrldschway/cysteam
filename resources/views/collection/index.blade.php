@extends('layouts.admin')

@section('title', 'Collection')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-primary">Collections</a>
    </li>
@endsection

@section('content')

<div class="row">
    {{-- Total Outstanding Balance --}}
    <div class="col-xl-4">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">@money($totalReceivables->sum('outstanding_balance') ?? 0, 'PHP')</span>
                <span class="font-weight-bold text-muted  font-size-sm">
                        Total Receivables
                </span>
            </div>
        </div>
    </div>
    {{-- Total Outstanding Balance --}}

    {{-- Customers --}}
    <div class="col-xl-4">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">{{ $totalCustomers }}</span>
                <span class="font-weight-bold text-muted  font-size-sm">
                        Total Customers
                </span>
            </div>
        </div>
    </div>
    {{-- Customers --}}
    {{-- Collection Due --}}
    <div class="col-xl-4">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">{{ $dueCount }}</span>
                <span class="font-weight-bold text-muted  font-size-sm">
                    <a href="{{ route('collections.dues') }}">
                        Collection Due
                    </a>
                </span>
            </div>
        </div>
    </div>
    {{-- Collection Due --}}
</div>

@livewire('collection.index')

@endsection
