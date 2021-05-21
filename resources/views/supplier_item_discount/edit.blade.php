@extends('layouts.admin')

@section('title', 'Edit Supplier Item Discount')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('supplierItemDiscounts.index', [$supplier->id, $supplierItem->id, $supplierItemDiscount->id]) }}" class="text-primary">Supplier Item Discount</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('supplierItemDiscounts.show', [$supplier->id, $supplierItem->id, $supplierItemDiscount->id]) }}" class="text-primary">Supplier Item Discount Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Edit Supplier Item Discount</a>
    </li>
@endsection

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Edit Supplier Item Discount</h3>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('supplierItemDiscounts.update', [$supplier->id, $supplierItem->id, $supplierItemDiscount->id]) }}">
                        @csrf
                        @method('PUT')
                        @include('supplier_item_discount._form')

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
