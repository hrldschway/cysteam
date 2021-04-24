@extends('layouts.admin')

@section('title', 'Create Supplier')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('suppliers.supplierDiscountIndex', $supplier->id) }}" class="text-primary">Supplier Discounts</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Create Supplier Discounts</a>
    </li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Create Supplier Discounts</h3>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('suppliers.supplierDiscountStore', $supplier->id) }}">
                        @csrf
                        @include('supplier.supplier_discount_form')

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
