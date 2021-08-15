@extends('layouts.admin')

@section('title', 'Expenses')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Expenses</a>
</li>
@endsection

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
                <img src="{{ asset('images/svg/expenses.svg') }}" />
            </div>
        </div>
        <div class="col-xl-6 d-flex align-items-center">
            <div class="">
                <div class="text-justify">
                    <span class="text-xl">
                        An expense is the cost of operations that a company incurs to generate revenue. As the popular saying goes, “it costs money to make money.”
                        Common expenses include payments to suppliers, employee wages, factory leases, and equipment depreciation.
                    </span>
                </div>
                <div class="d-flex justify-content-end mt-5">
                    <a class="btn btn-primary" href="{{ route('expenses.create') }}">
                        <i class="icon-xl la la-plus"></i> Create Expenses
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
