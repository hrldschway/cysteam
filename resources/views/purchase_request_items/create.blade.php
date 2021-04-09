@extends('layouts.admin')

@section('title', 'Add Purchase Request Item')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('purchaseRequests.index') }}" class="text-primary">Purchase Requests</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('purchaseRequests.show', $purchaseRequest->id) }}" class="text-primary">Purchase Request Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Create Purchase Request Item</a>
    </li>
@endsection

@section('content')
    {{-- <div class="row">
        <div class="col-md-8">
            <!--begin::Card-->
            <div class="card card-custom gutter-b example example-compact">
                <div class="card-header">
                    <h3 class="card-title"> Add Purchase Request Item </h3>
                </div>

                <div class="card-body">
                    <!--begin::Form-->
                    <form method="POST" action="{{ route('purchaseRequestItems.store', $purchaseRequest->id) }}">
                        @csrf

                        @include('purchase_request_items._form')

                        <div class="form-group row mb-0">
                            <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary">
                                    Add
                                </button>
                            </div>
                        </div>
                    </form>
                    <!--end::Form-->
                </div>
            </div>
            <!--end::Card-->
        </div>
    </div> --}}

    @livewire('purchase-request-items.form', ['purchaseRequestId' => $purchaseRequest->id], key('purchase-request-' . $purchaseRequest->id))
@endsection
