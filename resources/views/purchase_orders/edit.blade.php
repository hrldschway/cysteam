@extends('layouts.admin')

@section('title', 'Edit Purchase Order')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('purchaseOrders.index') }}" class="text-primary">Purchase Orders</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('purchaseOrders.show', $purchaseOrder->id) }}" class="text-primary">Purchase Order Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Edit Purchase Order</a>
    </li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-8">
            <!--begin::Card-->
            <div class="card card-custom gutter-b example example-compact">
                <div class="card-header">
                    <h3 class="card-title"> Edit Purchase Order </h3>
                </div>

                <div class="card-body">
                    <!--begin::Form-->
                    <form method="POST" action="{{ route('purchaseOrders.update', $purchaseOrder->id) }}">
                        @csrf

                        @method('PUT')

                        @include('purchase_orders._form')

                        <div class="form-group row mb-0">
                            <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary">
                                    Update
                                </button>
                            </div>
                        </div>
                    </form>
                    <!--end::Form-->
                </div>

            </div>
            <!--end::Card-->
        </div>
    </div>
@endsection
