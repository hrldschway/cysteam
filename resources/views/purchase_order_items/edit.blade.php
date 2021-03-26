@extends('layouts.admin')

@section('title', 'Edit Purchase Order Item')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('purchaseOrders.show', $purchaseOrderItem->purchaseOrder->id) }}" class="text-primary">Purchase Order</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Edit Purchase Order Item</a>
    </li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-8">
            <!--begin::Card-->
            <div class="card card-custom gutter-b example example-compact">
                <div class="card-header">
                    <h3 class="card-title"> Edit Purchase Order Item </h3>
                </div>

                <div class="card-body">
                    <!--begin::Form-->
                    <form method="POST" action="{{ route('purchaseOrderItems.update', [$purchaseOrder->id, $purchaseOrderItem->id]) }}">
                        @csrf
                        
                        @method('PUT')
                        
                        @include('purchase_order_items._form')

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
