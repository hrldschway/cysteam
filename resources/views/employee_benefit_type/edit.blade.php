@extends('layouts.admin')

@section('title', 'Edit Employee Benefit Type')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('employeeBenefitTypes.index') }}" class="text-primary">Employee Benefit Type</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('employeeBenefitTypes.show', $employeeBenefitType->id) }}" class="text-primary">Employee Benefit Type Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Edit Employee Benefit Type</a>
    </li>
@endsection

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3>Edit Employee Benefit Type</h3>
                    </div>

                    <div class="card-body">
                        <form method="POST" action="{{ route('employeeBenefitTypes.update', $employeeBenefitType->id) }}">
                            @csrf
                            @method('PUT')
                            @include('employee_benefit_type._form')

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
