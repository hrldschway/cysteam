@extends('layouts.admin')

@section('title', 'Edit Supplier Item')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('suppliers.index') }}" class="text-primary">Suppliers</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('suppliers.show', $supplier->id) }}" class="text-primary">{{ $supplier->name }}</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Edit Supplier Item</a>
    </li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-8">
            <!--begin::Card-->
            <div class="card card-custom gutter-b example example-compact">
                <div class="card-header">
                    <h3 class="card-title"> Edit Supplier Item </h3>
                </div>

                <!--begin::Form-->
                <form method="POST" action="{{ route('supplierItems.update', ['supplier' => $supplier->id, 'supplierItem' => $supplierItem->id]) }}">
                    @csrf

                    @method('PUT')

                    @include('supplierItem._form')

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary mr-2">Update</button>
                    </div>
                </form>
                <!--end::Form-->

            </div>
            <!--end::Card-->
        </div>
    </div>
@endsection
