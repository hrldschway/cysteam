@extends('layouts.admin')

@section('title', 'Edit Brand')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('brands.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('brands.show', $brand->id) }}" class="text-primary">Brand Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Edit Brand</a>
    </li>
@endsection

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Edit Brand</h3>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('brands.update', $brand->id) }}">
                        @csrf
                        @method('PUT')
                        @include('brand._form')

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
