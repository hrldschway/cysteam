@extends('layouts.admin')

@section('title', 'Waybill')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Overview</a>
</li>
@endsection

@section('content')
<div class="my-5">
    <h2>
        Waybill
    </h2>
</div>
<div class="card">
    <div class="col-md-12 d-flex py-10">
        <div class="col-xl-6">
            <div class="d-flex justify-content-center">
                <img src="{{ asset('images/svg/waybill.svg') }}" />
            </div>
        </div>
        <div class="col-xl-6 d-flex align-items-center">
            <div class="">
                <div class="text-justify">
                    <span class="text-xl">
                        You can create a waybill and attach it to the inventory of items.
                    </span>
                </div>
                <div class="d-flex justify-content-end mt-5">
                    <a class="btn btn-sm btn-primary" href="{{ route('waybills.create') }}">
                        <i class="flaticon-add icon-md"></i> Create Waybill
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
