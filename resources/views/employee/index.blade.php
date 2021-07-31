@extends('layouts.admin')

@section('title', 'Employees')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Employees</a>
</li>
@endsection

@section('content')

@livewire('employee.index')

@endsection
