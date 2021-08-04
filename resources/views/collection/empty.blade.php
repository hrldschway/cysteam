@extends('layouts.admin')

@section('title', 'Inventories')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Collection</a>
</li>
@endsection

@section('content')
<div class="my-5">
    <h2>
        Collection
    </h2>
</div>
<div class="card">
    <div class="col-md-12 d-flex py-10">
        <div class="col-xl-6">
            <div class="d-flex justify-content-center">
                <img src="{{ asset('images/svg/collection.svg') }}" />
            </div>
        </div>
        <div class="col-xl-6 d-flex align-items-center">
            <div class="">
                <div class="text-justify">
                    <span class="text-xl">
                        The collection is the list of all customers who have debts to your store or company. There have two sources of collection one is from the Debt, and the other one is when the Booking/POS transaction is credit.
                    </span>
                </div>
                <div class="d-flex justify-content-end mt-5">
                    <a class="btn btn-primary mr-2" href="{{ route('debts.create') }}">
                        <i class="icon-xl la la-plus"></i> Create Debt
                    </a>
                    <a class="btn btn-primary" href="{{ route('bookings.create') }}">
                        <i class="icon-xl la la-plus"></i> Create Booking
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
