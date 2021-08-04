@extends('layouts.admin')

@section('title', 'Refunds and Bad Orders')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Refunds and Bad Orders</a>
</li>
@endsection

@section('showDateFilter', true)

@section('content')
<div class="my-5">
    <h2>
        Refunds and Bad Orders
    </h2>
</div>
<div class="card">
    <div class="col-md-12 d-flex py-10">
        <div class="col-xl-6">
            <div class="d-flex justify-content-center">
                <img src="{{ asset('images/svg/reports.svg') }}" />
            </div>
        </div>
        <div class="col-xl-6 d-flex align-items-center">
            <div class="">
                <div class="text-justify">
                    <span class="text-xl">
                        A refund usually means getting your money back when you return something you had bought. You return the product because you don’t want it. Sometimes, rather than giving money, the seller may either give you a replacement item or a voucher. In most cases, the voucher is only usable at that store.
                        To create refunds, go to receipts and select a receipt you want to have a refund or bad order.
                    </span>
                </div>
                <div class="d-flex justify-content-end mt-5">
                    <a class="btn btn-primary" href="{{ route('receipts.index') }}">
                        <i class="icon-xl la la-plus"></i> Create Refund/Bad Order
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
