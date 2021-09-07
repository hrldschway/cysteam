@extends('layouts.admin')

@section('title', 'Employees Benefit')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Overview</a>
</li>
@endsection

@section('content')

@livewire('employee-benefit.index')

@endsection
