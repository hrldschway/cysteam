@extends('layouts.admin')

@section('title', 'Edit Purchase Order')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <!--begin::Card-->
            <div class="card card-custom gutter-b example example-compact">
                <div class="card-header">
                    <h3 class="card-title"> Edit Purchase Order </h3>
                </div>

                <!--begin::Form-->
                <form method="POST" action="{{ route('purchase_orders.update', $purchaseOrder->id) }}">
                    @csrf
                    
                    @method('PUT')
                    
                    @include('purchaseOrder._form')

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
