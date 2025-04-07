@extends('layouts.admin')

@section('title', 'Batch Delivery')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Overview</a>
</li>
@endsection

@section('content')
<div class="my-5">
    <h2>
        Batch Delivery
    </h2>
</div>
<div class="card">
    <div class="col-md-12 d-flex py-10">
        <div class="col-xl-6">
            <div class="d-flex justify-content-center">
                <img src="{{ asset('images/svg/delivery.svg') }}" />
            </div>
        </div>
        <div class="col-xl-6 d-flex align-items-center">
            <div class="">
                <div class="text-justify">
                    <span class="text-xl">
                        Batch Delivery is the process of transporting goods from a source location to a predefined destination. To create delivery you must have a receipt or invoice. 
                    </span>
                </div>
                <div class="d-flex justify-content-end mt-5">
                    <a class="btn btn-sm btn-primary" href="{{ route('batchDeliveries.create') }}">
                        <i class="flaticon-add icon-md"></i> Create Batch Delivery
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
