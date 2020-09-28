@extends('layouts.admin')

@section('title', 'Show Supplier Product')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Supplier Product Info</div>

                <div class="card-body">
                    {{--Product --}}
                    <div class="form-group row">
                        <label for="name" class="col-md-3 col-form-label text-md-right">Product:</label>

                        <div class="col-md-6">
                            <label for="name" class="col-md-9 col-form-label text-md-left">{{ $supplierProduct->name }}</label>
                        </div>
                    </div>
                    {{--Product --}}

                    {{-- Price --}}
                    <div class="form-group row">
                        <label for="price" class="col-md-3 col-form-label text-md-right">Price:</label>

                        <div class="col-md-6">
                            <label for="price" class="col-md-9 col-form-label text-md-left">{{ $supplierProduct->price }}</label>
                        </div>
                    </div>
                    {{-- Price --}}

                    {{-- Remarks --}}
                    <div class="form-group row">
                        <label for="remarks" class="col-md-3 col-form-label text-md-right">Remarks:</label>

                        <div class="col-md-6">
                            <label for="remarks" class="col-md-9 col-form-label text-md-left">{{ $supplierProduct->remarks }}</label>
                        </div>
                    </div>
                    {{-- Remarks--}}

                    {{-- Supplier --}}
                    <div class="form-group row">
                        <label for="supplier" class="col-md-3 col-form-label text-md-right">Supplier:</label>

                        <div class="col-md-6">
                            <label for="supplier" class="col-md-9 col-form-label text-md-left">{{ $supplierProduct->supplier->name }}</label>
                        </div>
                    </div>
                    {{-- Supplier--}}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
