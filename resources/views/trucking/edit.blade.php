@extends('layouts.admin')

@section('title', 'Edit Trucking')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('truckings.index') }}" class="text-primary">Truckings</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('truckings.show', $trucking->id) }}" class="text-primary">Trucking Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Edit Trucking</a>
    </li>
@endsection

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3>Edit Trucking</h3>
                    </div>

                    <div class="card-body">
                        <form method="POST" action="{{ route('truckings.update', $trucking->id) }}">
                            @csrf
                            @method('PUT')
                            @include('trucking._form')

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
