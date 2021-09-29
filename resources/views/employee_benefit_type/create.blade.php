@extends('layouts.admin')

@section('title', 'Add Employee Benefit Type')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('employeeBenefitTypes.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Create Employee Benefit Type</a>
    </li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>Create Employee Benefit Type</h3>
                </div>

                <div class="card-body">
                    <form class="form-app-create" method="POST" action="{{ route('employeeBenefitTypes.store') }}">
                        @csrf
                        @include('employee_benefit_type._form')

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
