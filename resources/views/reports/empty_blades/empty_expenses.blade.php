@extends('layouts.admin')

@section('title', 'Expenses')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Overview</a>
</li>
@endsection

@section('showDateFilterWithYear', true)

@section('content')
<div class="my-5">
    <h2>
        Expenses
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
                        An expense report is a form that tracks business spending. An expense report form includes any purchases that are necessary to run a business, such as parking, meals, gas or hotels, according to Entrepreneur.
                    </span>
                </div>
                <div class="d-flex justify-content-end mt-5">
                    <a class="btn btn-sm btn-primary" href="{{ route('expenses.create') }}">
                        <i class="flaticon-add icon-md"></i> Create Expenses
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
