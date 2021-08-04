@extends('layouts.admin')

@section('title', 'Inventory Count Discrepancy')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Inventory Count Discrepancy</a>
</li>
@endsection

@section('content')
<div class="my-5">
    <h2>
        Inventory Count Discrepancy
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
                        An inventory discrepancy happens when the actual on-hand inventory stock is different from the item quantity recorded in an inventory system. Discrepancies are not uncommon and can have a substantially negative impact on any business operation.
                    </span>
                </div>
                <div class="d-flex justify-content-end mt-5">
                    <a class="btn btn-primary" href="{{ route('inventoryCountDiscrepancies.create') }}">
                        <i class="icon-xl la la-plus"></i> Create Inventory Count Discrepancy
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
