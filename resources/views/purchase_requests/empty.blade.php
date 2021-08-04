@extends('layouts.admin')

@section('title', 'Purchase Request')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Purchase Request</a>
</li>
@endsection

@section('content')
<div class="my-5">
    <h2>
        Purchase Request
    </h2>
</div>
<div class="card">
    <div class="col-md-12 d-flex py-10">
        <div class="col-xl-6">
            <div class="d-flex justify-content-center">
                <img src="{{ asset('images/svg/prs.svg') }}" />
            </div>
        </div>
        <div class="col-xl-6 d-flex align-items-center">
            <div class="">
                <div class="text-justify">
                    <span class="text-xl">
                        A purchase requisition form is an internal document used by an employee to purchase goods or services on behalf of their firm. These purchases may be for business operations (such as office supplies), inventory, or manufacturing inputs.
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
