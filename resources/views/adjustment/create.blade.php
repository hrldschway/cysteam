@extends('layouts.admin')

@section('title', 'Add Adjustment')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('adjustments.index') }}" class="text-primary">Adjustments</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('customers.show', $customer->id) }}" class="text-primary">Customer</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Create Adjustment</a>
    </li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3>Are you sure you want to create this adjustment?</h3>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('adjustments.store', $customer->id) }}">
                    @csrf
                    @include('adjustment._form')

                    <div class="form-group  mb-0">
                        <div>
                            <a class="btn btn-secondary font-weight-bolder d-flex float-left" href="{{ route('customers.show', $customer->id) }}">
                                Cancel
                            </a>
                        </div>
                        <div class=" d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                Yes
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
