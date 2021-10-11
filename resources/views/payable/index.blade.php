@extends('layouts.admin')

@section('title', 'Collection')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Overview</a>
    </li>
@endsection

@section('content')
<div>
    
</div>
<div class="row">
    <div class="col-xl-4">
        <div class="card card-custom bgi-no-repeat gutter-b" style="background-position: right top; background-size: 30% auto; background-image: url({{ asset('metronic/media/svg/shapes/abstract-1.svg')  }})">
            <div class="card-body">
                <span class="card-title font-weight-bolder text-dark-75 font-size-h3 mb-0 mt-0 d-block">@money($totalPayables ?? 0, 'PHP')</span>
                <span class="font-weight-bold text-muted  font-size-sm">
                        Total Payable
                </span>
            </div>
        </div>
    </div>
    <div class="col-lg-12">
        <a href="{{ route('payables.exportPayable') }}" 
            class="btn btn-primary m-2 float-right">
            <span class="navi-icon">
                <i class="la la-download"></i>
            </span>
            <span class="navi-text">Export</span>
        </a>
    </div>
</div>
    @livewire('payable.index')
@endsection