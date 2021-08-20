@extends('layouts.admin')

@section('title', 'Edit Employee Benefit ')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('employeeBenefits.index') }}" class="text-primary">Employee Benefit </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('employeeBenefits.show', $employeeBenefit->id) }}" class="text-primary">Employee Benefit  Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Edit Employee Benefit </a>
    </li>
@endsection

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3>Edit Employee Benefit </h3>
                    </div>

                    <div class="card-body">
                        <form method="POST" action="{{ route('employeeBenefits.update', $employeeBenefit->id) }}">
                            @csrf
                            @method('PUT')
                            @include('employee_benefit._form')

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
