@extends('layouts.admin')

@section('title', 'Edit Vendor')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('vendors.index') }}" class="text-primary">Vendors</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('vendors.show', $vendor->id) }}" class="text-primary">Vendor Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Edit Vendor</a>
    </li>
@endsection

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Edit Vendor</h3>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('vendors.update', $vendor->id) }}">
                        @csrf
                        @method('PUT')
                        @include('partner._form')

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
