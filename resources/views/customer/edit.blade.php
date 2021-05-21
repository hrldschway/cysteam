@extends('layouts.admin')

@section('title', 'Edit Customer')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('customers.index') }}" class="text-primary">Customers</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('customers.show', $customer->id) }}" class="text-primary">Customer Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Edit Customer</a>
    </li>
@endsection

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3>Edit Customer</h3>
                    </div>

                    <div class="card-body">
                        <form method="POST" action="{{ route('customers.update', $customer->id) }}">
                            @csrf
                            @method('PUT')
                            @include('customer._form')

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
