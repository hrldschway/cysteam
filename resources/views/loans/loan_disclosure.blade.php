@extends('layouts.admin')

@section('title', 'Loan Details')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('borrowers.index') }}" class="text-muted">
            Overview
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('borrowers.show', $loan->borrower->id) }}" class="text-muted">
            {{ $loan->borrower->name }}
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('loans.show', $loan->id) }}" class="text-muted">
            Loan Details
        </a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">
            Manage Disclosure Statement and Acknowledgement
        </span>
    </li>
@endsection

@section('content')
    @livewire('loan-disclosures.loan-disclosure-form', ['loanId' => $loan->id], key('loan-details-' . $loan->id))
@endsection
