@extends('layouts.admin')

@section('title', 'Expired Inventory')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Expired Inventory</a>
</li>
@endsection

@section('content')
<div class="my-5">
    <h2>
        Expired Inventory
    </h2>
</div>
<div class="card">
    <div class="col-md-12 d-flex py-10">
        <div class="col-xl-6">
            <div class="d-flex justify-content-center">
                <img src="{{ asset('images/svg/expired.svg') }}" />
            </div>
        </div>
        <div class="col-xl-6 d-flex align-items-center">
            <div class="">
                <div class="text-justify">
                    <span class="text-xl">                
                        You will see the list of expired inventories here. You will monitor your expired inventory by putting an expiration date. 
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
