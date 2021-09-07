@extends('layouts.admin')

@section('title', 'Receipt')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Overview</a>
</li>
@endsection

@section('content')
<div class="subheader py-2 py-lg-6  subheader-solid " id="kt_subheader">
    <div class=" container-fluid  d-flex align-items-center justify-content-end flex-wrap flex-sm-nowrap">
        <x-date-filter :filter="$filter"/>
    </div>
</div>
<div class="my-5">
    <h2>
        Receipt
    </h2>
</div>
<div class="card">
    <div class="col-md-12 d-flex py-10">
        <div class="col-xl-6">
            <div class="d-flex justify-content-center">
                <img src="{{ asset('images/svg/receipts.svg') }}" />
            </div>
        </div>
        <div class="col-xl-6 d-flex align-items-center">
            <div class="">
                <div class="text-justify">
                    <span class="text-xl">
                        A receipt is a process that many businesses will need to do for their own and their customer’s records. To create receipt, go to booking and make a transaction.
                    </span>
                </div>
                <div class="d-flex justify-content-end mt-5">
                    <a class="btn btn-primary" href="{{ route('bookings.create') }}">
                        <i class="icon-xl la la-plus"></i> Create Booking
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
