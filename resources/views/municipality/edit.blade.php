@extends('layouts.admin')

@section('title', 'Edit Municipality')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('municipalities.index') }}" class="text-primary">Municipalities</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('municipalities.show', $municipality->id) }}" class="text-primary">Municipality Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Edit Municipality</a>
    </li>
@endsection

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Edit Municipality</h3>
                </div>

                <div class="card-body">
                    <form method="POST" action="{{ route('municipalities.update', $municipality->id) }}">
                        @csrf
                        @method('PUT')
                        @include('municipality._form')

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
