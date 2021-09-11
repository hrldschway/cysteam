@extends('layouts.admin')

@section('title', 'Employees')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Overview</a>
</li>
@endsection

@section('content')

@livewire('employee-benefit-type.index')

@endsection
