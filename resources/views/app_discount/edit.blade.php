@extends('layouts.admin')

@section('title', 'Edit App Discount')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('appDiscounts.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('appDiscounts.show', $appDiscount->id) }}" class="text-primary">App Discount Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Edit App Discount</a>
    </li>
@endsection

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Edit App Discount</h3>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('appDiscounts.update', $appDiscount->id) }}">
                        @csrf
                        @method('PUT')
                        @include('app_discount._form')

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
