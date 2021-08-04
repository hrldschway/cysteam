@extends('layouts.admin')

@section('title', 'Inventories')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Inventories</a>
</li>
@endsection

@section('content')
<div class="my-5">
    <h2>
        Inventories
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
                        Inventory refers to all the items, goods, merchandise, and materials held by a business for
                        selling in the market to earn a profit.
                    </span>
                </div>
                <div class="d-flex justify-content-end mt-5">
                    <a class="btn btn-primary mr-2" href="{{ route('inventories.importForm') }}">
                        <i class="icon-xl la la-upload"></i> Import
                    </a>

                    <a class="btn btn-primary" href="{{ route('inventories.create') }}">
                        <i class="icon-xl la la-plus"></i> Create Inventory
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
