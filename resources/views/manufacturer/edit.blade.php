@extends('layouts.admin')

@section('title', 'Edit Manufacturer')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('manufacturers.index') }}" class="text-primary">Manufacturers</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('manufacturers.show', $manufacturer->id) }}" class="text-primary">Manufacturer Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Edit Manufacturer</a>
    </li>
@endsection

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3>Edit Manufacturer</h3>
                    </div>

                    <div class="card-body">
                        <form method="POST" action="{{ route('manufacturers.update', $manufacturer->id) }}">
                            @csrf
                            @method('PUT')
                            @include('manufacturer._form')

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
