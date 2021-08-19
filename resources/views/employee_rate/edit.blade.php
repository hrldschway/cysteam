@extends('layouts.admin')

@section('title', 'Edit Employee Rate')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('employeeRates.index') }}" class="text-primary">Employee Rate</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('employeeRates.show', $employeeRate->id) }}" class="text-primary">Employee Rate Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Edit Employee Rate</a>
    </li>
@endsection

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3>Edit Employee Rate</h3>
                    </div>

                    <div class="card-body">
                        <form method="POST" action="{{ route('employeeRates.update', $employeeRate->id) }}">
                            @csrf
                            @method('PUT')
                            @include('employee_rate._form')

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
