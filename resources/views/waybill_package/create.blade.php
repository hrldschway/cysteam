@extends('layouts.admin')

@section('title', 'Add Package')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('packages.index') }}" class="text-primary">Packages</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Create Package</a>
    </li>
@endsection

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Create Package</h3>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('packages.store') }}">
                        @csrf
                        @include('waybill_package._form')

                        <div class="form-group row mb-0">
                            <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary">
                                    Add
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
