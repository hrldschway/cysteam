@extends('layouts.admin')

@section('title', 'Customer')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Overview</a>
</li>
@endsection

@section('content')
<div class="my-5">
    <h2>
        Customer
    </h2>
</div>
<div class="card">
    <div class="col-md-12 d-flex py-10">
        <div class="col-xl-6">
            <div class="d-flex justify-content-center">
                <img src="{{ asset('images/svg/customers.svg') }}" />
            </div>
        </div>
        <div class="col-xl-6 d-flex align-items-center">
            <div class="">
                <div class="text-justify">
                    <span class="text-xl">
                        Customers are required if you want to create invoices.
                    </span>
                </div>
                <div class="d-flex justify-content-end mt-5">
                    <a class="btn btn-primary mr-2" href="{{ route('customers.import') }}">
                        <i class="icon-xl la la-upload"></i> Import
                    </a>

                    <a class="btn btn-primary" href="{{ route('customers.create') }}">
                        <i class="icon-xl la la-plus"></i> Create Customer
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
