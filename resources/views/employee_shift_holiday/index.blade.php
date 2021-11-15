@extends('layouts.admin')

@section('title', 'Employee Shift Holiday')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Overview</a>
</li>
@endsection

@section('content')

@livewire('employee-shift-holiday.index')

@endsection
