@extends('layouts.admin')

@section('title', 'Create Stock Adjustment')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('stockAdjustments.index') }}" class="text-muted">Stock Adjustments</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-primary">Create Stock Adjustment</a>
    </li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                Create Stock Adjustment
            </div>

            <div class="card-body">
                <form method="POST" action="{{ route('stockAdjustments.store') }}">
                    @csrf
                    @include('stock_adjustment._form')

                    <div class="form-group row mb-0">
                        <div class="col-md-7 offset-md-4 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                Save
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection
