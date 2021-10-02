@extends('layouts.admin')

@section('title', 'Add Customer Category')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('customerCategories.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Create Customer Category</a>
    </li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>Create Customer Category</h3>
            </div>

            <div class="card-body">
                <form class="form-app-create" method="POST" action="{{ route('customerCategories.store', ['from' => request()->from]) }}">
                    @csrf
                    @include('customer_category._form')

                    <div class="form-group row mb-0">
                        <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary btn-app-create">
                                Create
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection
