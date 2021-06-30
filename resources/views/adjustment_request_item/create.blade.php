@extends('layouts.admin')

@section('title', 'Add Adjustment Request')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('customers.show', $adjustment->partner->id) }}" class="text-primary">Customer</a>
    </li> 
    <li class="breadcrumb-item">
        <a href="{{ route('adjustments.show', $adjustment->id) }}" class="text-primary">Adjustment Details</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('adjustmentRequests.show', [$adjustment->id, $adjustmentRequest->id]) }}" class="text-primary">Adjustment Request Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Create Adjustment Request Item</a>
    </li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>Create Adjustment Request Item</h3>
            </div>

            <div class="card-body">
                <form method="POST" action="{{ route('adjustmentRequestItems.store', [$adjustment->id, $adjustmentRequest->id]) }}">
                    @csrf
                    @include('adjustment_request_item._form')

                    <div class="form-group row mb-0">
                        <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                Add
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
