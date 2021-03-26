@extends('layouts.admin')

@section('title', 'Edit Category')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('categories.index') }}" class="text-primary">Categories</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('categories.show', $category->id) }}" class="text-primary">Category Details</a>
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
                    <h3>Edit Category</h3>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('categories.update', $category->id) }}">
                        @csrf
                        @method('PUT')
                        @include('category._form')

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
