@extends('layouts.admin')

@section('title', 'Trucking')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Overview</a>
</li>
@endsection

@section('content')
<div class="my-5">
    <h2>
        Trucking
    </h2>
</div>
<div class="card">
    <div class="col-md-12 d-flex py-10">
        <div class="col-xl-6">
            <div class="d-flex justify-content-center">
                <img src="{{ asset('images/svg/truckings.svg') }}" />
            </div>
        </div>
        <div class="col-xl-6 d-flex align-items-center">
            <div class="">
                <div class="text-justify">
                    <span class="text-xl">
                        Trucking can be used for creating inventory for your rollout store and for delivering your goods from one place to another.
                    </span>
                </div>
                <div class="d-flex justify-content-end mt-5">
                    <a class="btn btn-primary" href="{{ route('truckings.create') }}">
                        <i class="icon-xl la la-plus"></i> Create Trucking
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
