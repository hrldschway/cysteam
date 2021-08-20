@extends('layouts.admin')

@section('title', 'Payables')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Overview</a>
</li>
@endsection

@section('content')
<div class="my-5">
    <h2>
        Payables
    </h2>
</div>
<div class="card">
    <div class="col-md-12 d-flex py-10">
        <div class="col-xl-6">
            <div class="d-flex justify-content-center">
                <img src="{{ asset('images/svg/payables.svg') }}" />
            </div>
        </div>
        <div class="col-xl-6 d-flex align-items-center">
            <div class="">
                <div class="text-justify">
                    <span class="text-xl">
                        A payable is created any time money is owed by a firm for services rendered or products provided that has not yet been paid for by the firm. This can be from a purchase from a vendor on credit, or a subscription or installment payment that is due after goods or services have been received.
                    </span>
                </div>
                <div class="d-flex justify-content-end mt-5">
                    <a class="btn btn-primary mr-5" href="{{ route('purchaseRequests.create') }}">
                        <i class="icon-xl la la-plus"></i> Create Purchase Request
                    </a>

                    <a class="btn btn-primary" href="{{ route('expenses.create') }}">
                        <i class="icon-xl la la-plus"></i> Create Expense
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
