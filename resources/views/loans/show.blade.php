@extends('layouts.admin')

@section('title', 'Loan Details')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('borrowers.show', $loan->borrower_id) }}" class="text-primary">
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
    @livewire('loans.loan-details', ['loanId' => $loan->id], key('loan-details-' . $loan->id))
    @livewire('loan-guarantors.loan-guarantor-index', ['loanId' => $loan->id], key('loan-guarantors-' . $loan->id))
    @livewire('loans.loanfile', ['loanId' => $loan->id], key('loan-files-' . $loan->id))
@endsection
