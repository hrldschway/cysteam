@extends('layouts.admin')

@section('title', 'Reports')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Overview</a>
</li>
@endsection

@section('showDateFilter', true)

@section('content')
<div class="my-5">
    <h2>
        Reports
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
                        A sales report, or sales analysis report, gives an overview of the state of the sales activities within a company. It shows the different trends happening in the sales volume over a certain time, but also analyzes the different steps of the sales funnel and the performance of sales executives.
                    </span>
                </div>
                <div class="d-flex justify-content-end mt-5">
                    <a class="btn btn-sm btn-primary" href="{{ route('bookings.create') }}">
                        <i class="flaticon-add icon-md"></i> Create Invoice
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
