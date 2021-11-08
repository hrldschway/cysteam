@extends('layouts.admin')

@section('title', 'Employee Shift')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Overview</a>
</li>
@endsection

@section('content')

@livewire('employee-shift.index')

@endsection
