@extends('layouts.admin')

@section('title', 'Edit Department ')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('departments.index') }}" class="text-primary">Department </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('departments.show', $department->id) }}" class="text-primary">Department  Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Edit Department </a>
    </li>
@endsection

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3>Edit Department </h3>
                    </div>

                    <div class="card-body">
                        <form method="POST" action="{{ route('departments.update', $department->id) }}">
                            @csrf
                            @method('PUT')
                            @include('department._form')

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
