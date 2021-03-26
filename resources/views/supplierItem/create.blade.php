@extends('layouts.admin')

@section('title', 'Add Supplier Item')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('suppliers.index') }}" class="text-primary">Suppliers</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('suppliers.show', $supplier->id) }}" class="text-primary">{{ $supplier->name }}</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Create Supplier Item</a>
    </li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <h3>Create Supplier Item</h3>
                    </div>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('supplierItems.store', $supplier->id) }}">
                        @csrf

                        @include('supplierItem._form')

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
