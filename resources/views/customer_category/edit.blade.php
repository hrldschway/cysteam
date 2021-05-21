@extends('layouts.admin')

@section('title', 'Edit Category')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('customerCategories.index') }}" class="text-primary">Categories</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('customerCategories.show', $customerCategory->id) }}" class="text-primary">Customer Category Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Edit Category</a>
    </li>
@endsection

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Edit Customer Category</h3>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('customerCategories.update', $customerCategory->id) }}">
                        @csrf
                        @method('PUT')
                        @include('customer_category._form')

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
