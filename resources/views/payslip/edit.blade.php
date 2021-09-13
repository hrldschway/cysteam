@extends('layouts.admin')

@section('title', 'Edit Payslip')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('payrolls.show', $payroll->id) }}" class="text-primary">PayslipDetails </a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Edit Payslip</a>
    </li>
@endsection

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3>Edit Payslip</h3>
                    </div>

                    <div class="card-body">
                        <form method="POST" action="{{ route('payslips.update', [$payroll->id, $payslip->id]) }}">
                            @csrf
                            @method('PUT')
                            @include('payslip._form')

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