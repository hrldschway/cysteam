@extends('layouts.admin')

@section('title', 'Edit Payroll ')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('payrolls.index') }}" class="text-primary">Overview </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('payrolls.show', $payroll->id) }}" class="text-primary">Payroll  Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Edit Payroll </a>
    </li>
@endsection

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3>Edit Payroll </h3>
                    </div>

                    <div class="card-body">
                        <form method="POST" action="{{ route('payrolls.update', $payroll->id) }}">
                            @csrf
                            @method('PUT')
                            @include('payroll._form')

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
