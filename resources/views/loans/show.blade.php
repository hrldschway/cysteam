@extends('layouts.admin')

@section('title', 'Loan Details')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('loans.index') }}" class="text-primary">
            Overview
        </a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">
            Loan Details
        </a>
    </li>
@endsection

@section('content')
    @livewire('loans.loan-details', ['loanId' => $loan->id], 'loan-details-' . $loan->id)
@endsection
