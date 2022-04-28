@extends('layouts.admin')

@section('title', 'Show Employee Shift Holiday')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('employeeLoans.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Employee Loan Details</a>
    </li>
@endsection

@section('content')
    @livewire('employee-loans.show', ['employeeLoanId' => $employeeLoan->id], key('employee-loans-{{ $employeeLoan->id }}-details'))
@endsection
