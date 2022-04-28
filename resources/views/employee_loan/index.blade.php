@extends('layouts.admin')

@section('title', 'Employee Loans')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('employeeDashboards.index') }}" class="text-primary">Employee Dashboard</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Overview</a>
    </li>
@endsection

@section('content')
    @livewire('employee-loans.index', key('employee-loans-index'))
@endsection
