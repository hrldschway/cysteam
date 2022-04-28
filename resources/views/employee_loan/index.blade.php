@extends('layouts.admin')

@section('title', 'Employee Loans')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Overview</a>
    </li>
@endsection

@section('content')
    @livewire('employee-loans.index', key('employee-loans-index'))
@endsection
