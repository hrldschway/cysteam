@extends('layouts.admin')

@section('title', 'Edit Employee Shift')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('employeeShifts.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('employeeShifts.show', $employeeShift->id) }}" class="text-primary">Employee Shift Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Edit Employee Shift</a>
    </li>
@endsection

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3>Edit Employee Shift</h3>
                    </div>

                    <div class="card-body">
                        <form method="POST" action="{{ route('employeeShifts.update', $employeeShift->id) }}">
                            @csrf
                            @method('PUT')
                            @include('employee_shift._form')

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
