@extends('layouts.admin')

@section('title', 'Add Employee')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('employees.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Create Employee</a>
    </li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Create Employee</h3>
                </div>

                <div class="card-body">
                    <form class="form-app-create" method="POST" action="{{ route('employees.store', ['from' => request()->from, 'supplierId' => request()->supplierId]) }}">
                        @csrf
                        @include('employee._form')

                        <div class="form-group row mb-0">
                            <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary btn-app-create">
                                    Add
                                </button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
