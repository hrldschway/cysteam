@extends('layouts.admin')

@section('title', 'Purchase Order')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Purchase Order</a>
</li>
@endsection

@section('content')
<div class="my-5">
    <h2>
        Purchase Order
    </h2>
</div>
<div class="card">
    <div class="col-md-12 d-flex py-10">
        <div class="col-xl-6">
            <div class="d-flex justify-content-center">
                <img src="{{ asset('images/svg/purchaseOrders.svg') }}" />
            </div>
        </div>
        <div class="col-xl-6 d-flex align-items-center">
            <div class="">
                <div class="text-justify">
                    <span class="text-xl">
                        If the purchase requisition form receives all of its needed approvals, a purchase order is generated and sent to the vendor. Once it is accepted, by the vendor the purchase becomes a legally binding contract.
                    </span>
                </div>
                <div class="d-flex justify-content-end mt-5">
                    <a class="btn btn-primary" href="{{ route('purchaseRequests.create') }}">
                        <i class="icon-xl la la-plus"></i> Create Purchase Request
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
