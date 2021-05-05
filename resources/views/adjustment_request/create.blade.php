@extends('layouts.admin')

@section('title', 'Add Adjustment Request')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('adjustments.index') }}" class="text-primary">Adjustments</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('adjustments.show', $adjustment->id) }}" class="text-primary">Adjustment Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Create Adjustment Request</a>
    </li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>Create Adjustment Request</h3>
            </div>

            <div class="card-body">
                <form method="POST" action="{{ route('adjustmentRequests.store', $adjustment->id) }}">
                    @csrf
                    @include('adjustment_request._form')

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
