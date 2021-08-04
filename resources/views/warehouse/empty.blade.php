@extends('layouts.admin')

@section('title', 'Warehouse')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Warehouse</a>
</li>
@endsection

@section('content')
<div class="my-5">
    <h2>
        Warehouse
    </h2>
</div>
<div class="card">
    <div class="col-md-12 d-flex py-10">
        <div class="col-xl-6">
            <div class="d-flex justify-content-center">
                <img src="{{ asset('images/svg/warehouses.svg') }}" />
            </div>
        </div>
        <div class="col-xl-6 d-flex align-items-center">
            <div class="">
                <div class="text-justify">
                    <span class="text-xl">
                        You can create a warehouse and attach it to the inventory items. Inside the warehouse, you will see how many items are inside the warehouse and you will see how many bad stocks.
                    </span>
                </div>
                <div class="d-flex justify-content-end mt-5">
                    <a class="btn btn-primary" href="{{ route('warehouses.create') }}">
                        <i class="icon-xl la la-plus"></i> Create Warehouse
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
