@extends('layouts.admin')

@section('title', 'Ending Inventory')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Ending Inventory</a>
</li>
@endsection

@section('content')
<div class="my-5">
    <h2>
        Ending Inventory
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
                        Ending inventory is the value of goods available for sale at the end of an accounting period. It is the beginning inventory plus net purchases minus cost of goods sold. Net purchases refer to inventory purchases after returns or discounts have been taken out. While the number of inventory units remains the same at the end of an accounting period, the value of ending inventory is affected by the inventory valuation method selected. FIFO (first in, first out) method is used during a period of rising prices or inflationary pressures as it generates a higher ending inventory valuation than LIFO (last in, first out). As such, certain businesses strategically select LIFO or FIFO methods based on different business environments.
                    </span>
                </div>
                <div class="d-flex justify-content-end mt-5">
                    <a class="btn btn-primary" href="{{ route('endingInventories.create') }}">
                        <i class="icon-xl la la-plus"></i> Create Ending Inventory
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
