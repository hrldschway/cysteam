@extends('layouts.admin')

@section('title', 'Add Supplier Item')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <!--begin::Card-->
            <div class="card card-custom gutter-b example example-compact">
                <div class="card-header">
                    <h3 class="card-title"> Add Supplier Item </h3>
                </div>

                <!--begin::Form-->
                <form method="POST" action="{{ route('supplierItems.store', $supplier->id) }}">
                    @csrf

                    @include('supplierItem._form')

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary mr-2d">Add</button>
                    </div>
                </form>
                <!--end::Form-->

            </div>
            <!--end::Card-->
        </div>
    </div>
@endsection
