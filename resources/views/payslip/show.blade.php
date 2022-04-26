@extends('layouts.admin')

@section('title', 'Show Payslip')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('payrolls.show', $payroll->id) }}" class="text-primary">Overview </a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Payslip Details</a>
    </li>
@endsection

@section('content')
    @livewire('payslips.show', ['payrollId' => $payroll->id, 'payslipId' => $payslip->id], key('payslip-{{ $payslip->id }}'))
@endsection
