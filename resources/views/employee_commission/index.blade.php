@extends('layouts.admin')

@section('title', 'Employee Commissions')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <span class="text-muted">Overview</span>
    </li>
@endsection

@section('content')
    @livewire('employee-commissions.index')
@endsection
