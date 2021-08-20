@extends('layouts.admin')

@section('title', 'Employees')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Employee Benefit Type</a>
</li>
@endsection

@section('content')

@livewire('employee-benefit-type.index')

@endsection
