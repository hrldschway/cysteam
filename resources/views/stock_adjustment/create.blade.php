@extends('layouts.admin')

@section('title', 'Stock Adjustment')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Stock Adjustment</div>

            <div class="card-body">
                <form method="POST" action="{{ route('stockAdjustments.store') }}">
                    @csrf
                    @include('stock_adjustment._form')

                    <div class="form-group row mb-0">
                        <div class="col-md-6 offset-md-4 d-flex justify-content-end">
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
