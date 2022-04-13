@extends('layouts.admin')

@section('title', 'Employees')
@section('showDateFilterNoTime', true)
@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a href="{{ route('employeeDashboards.index') }}" class="text-primary">Employee Dashboard</a>
</li>
<li class="breadcrumb-item">
    <a href="{{ route('employees.show', $employee->id) }}" class="text-primary">Employee Details</a>
</li>
<li class="breadcrumb-item">
    <a class="text-muted">Overview</a>
</li>

@endsection

@section('content')

@livewire('employee.date-time-record', ['employeeId' => $employee->id])

@endsection
