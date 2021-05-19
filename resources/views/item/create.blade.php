@extends('layouts.admin')

@section('title', 'Add Item')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('items.index') }}" class="text-primary">Items</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Create Item</a>
    </li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Create Item</h3>
                    <button data-toggle="tooltip" title="Input Price without Tax">
                        <i class="fa fa-question-circle text-primary"></i>
                    </button>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('items.store', ['from' => request()->from, 'warehouseId' => request()->warehouseId]) }}">
                        @csrf
                        @include('item._form')

                        <div class="form-group row mb-0">
                            <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary">
                                    Create
                                </button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
