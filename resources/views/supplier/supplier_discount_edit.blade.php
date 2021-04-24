@extends('layouts.admin')

@section('title', 'Edit Supplier Discount')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('suppliers.supplierDiscountIndex', [$supplier->id, $supplierDiscount->id]) }}" class="text-primary">Supplier Discount</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('suppliers.supplierDiscountShow', [$supplier->id, $supplierDiscount->id]) }}" class="text-primary">Supplier Discount Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Edit Supplier Discount</a>
    </li>
@endsection

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Edit Supplier Discount</h3>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('suppliers.supplierDiscountUpdate', [$supplier->id, $supplierDiscount->id]) }}">
                        @csrf
                        @method('PUT')
                        @include('supplier.supplier_discount_form')

                        <div class="form-group row mb-0">
                            <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary">
                                    Update
                                </button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
