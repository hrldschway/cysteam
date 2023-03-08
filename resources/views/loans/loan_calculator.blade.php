@extends('layouts.admin')

@section('title', 'Add Collateral')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <span class="text-muted">Loan Calculator</span>
    </li>
@endsection

@section('content')
    @livewire('loans.loan-calculator', key('loan-calculator'))
@endsection
