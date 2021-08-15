@extends('layouts.admin')

@section('title', 'Receipt Entry')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Receipt Entry</a>
</li>
@endsection

@section('content')
<div class="my-5">
    <h2>
        Receipt Entry
    </h2>
</div>
<div class="card">
    <div class="col-md-12 d-flex py-10">
        <div class="col-xl-6">
            <div class="d-flex justify-content-center">
                <img src="{{ asset('images/svg/receiptEntry.svg') }}" />
            </div>
        </div>
        <div class="col-xl-6 d-flex align-items-center">
            <div class="">
                <div class="text-justify">
                    <span class="text-xl">
                        When the products or services are delivered by the vendor, the receiving department checks the order for quality and quantity. A three-way matching process checks the purchase order, order receipt/packaging slip, and invoice to confirm the accuracy of the order. This ensures that the finance or accounting team is paying only for the items that they have ordered and received, and not anything extra. If any returns are required, they are processed by the warehouse or receiving team.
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
