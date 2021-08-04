@extends('layouts.admin')

@section('title', 'Inventory Adjustment')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Inventory Adjustment</a>
</li>
@endsection

@section('content')
<div class="my-5">
    <h2>
        Inventory Adjustment
    </h2>
</div>
<div class="card">
    <div class="col-md-12 d-flex py-10">
        <div class="col-xl-6">
            <div class="d-flex justify-content-center">
                <img src="{{ asset('images/svg/inventories.svg') }}" />
            </div>
        </div>
        <div class="col-xl-6 d-flex align-items-center">
            <div class="">
                <div class="text-justify">
                    <span class="text-xl">                
                        Inventory adjustments are increases or decreases made in inventory to account for theft, loss, breakages, and errors in the amount or number of items received.
                    </span>
                </div>
                <div class="d-flex justify-content-end mt-5">
                    <a class="btn btn-primary" href="{{ route('inventoryAdjustments.create') }}">
                        <i class="icon-xl la la-plus"></i> Create Inventory Adjustment
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
