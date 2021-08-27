@extends('layouts.admin')

@section('title', 'Edit Bad Order')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('badOrders.index') }}" class="text-primary">Bad Orders</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('badOrders.show', $badOrder->id) }}" class="text-primary">Bad Order Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Edit Bad Order</a>
    </li>
@endsection

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3>Edit Bad Order</h3>
                    </div>

                    <div class="card-body">
                        <form method="POST" action="{{ route('badOrders.update', $badOrder->id) }}">
                            @csrf
                            @method('PUT')
                            @include('bad_order._form')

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
