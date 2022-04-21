@extends('layouts.admin')

@section('title', 'Payslip Deduction Types Overview')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Payslip Deduction Types Overview</a>
    </li>
@endsection

@section('content')
    @livewire('payslip-deduction-types.index')
@endsection
