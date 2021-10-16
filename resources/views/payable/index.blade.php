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
        <div class="card card-custom  gutter-b">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="font-size-h3 font-weight-bolder">@money($totalPayables ?? 0, 'PHP')</div>
                        <div class="text-black-50 font-size-lg font-weight-bold">
                            Total Payable
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="flaticon-coins text-success icon-3x"></i>
                    </div>
                </div>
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