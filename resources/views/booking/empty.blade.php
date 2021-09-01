@extends('layouts.admin')

@section('title', 'Booking')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Overview</a>
</li>
@endsection

@section('content')
<div class="my-5">
    <h2>
        Booking
    </h2>
</div>
<div class="card">
    <div class="col-md-12 d-flex py-10">
        <div class="col-xl-6">
            <div class="d-flex justify-content-center">
                <img src="{{ asset('images/svg/bookings.svg') }}" />
            </div>
        </div>
        <div class="col-xl-6 d-flex align-items-center">
            <div class="">
                <div class="text-justify">
                    <span class="text-xl">
                        Booking is the place where your customer makes a payment for products or services at your store. Simply put, every time a customer makes a purchase, they’re completing a point of sale transaction.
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
