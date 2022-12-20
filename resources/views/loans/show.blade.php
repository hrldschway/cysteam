@extends('layouts.admin')

@section('title', 'Loan Details')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('borrowers.index') }}" class="text-primary">
            Overview
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('borrowers.show', $loan->borrower->id) }}" class="text-primary">
            {{ $loan->borrower->customer->name }}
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
    @livewire('loan-collaterals.loan-collateral-index', ['loanId' => $loan->id], key('loan-collaterals-' . $loan->id))
    @livewire('loan-guarantors.loan-guarantor-index', ['loanId' => $loan->id], key('loan-guarantors-' . $loan->id))
    @livewire('loan-disclosures.loan-disclosure-index', ['loanId' => $loan->id], key('loan-disclosures-' . $loan->id))
    @livewire('loans.amortizations.amortizations-index', ['loanId' => $loan->id])
    @livewire('loans.loanfile', ['loanId' => $loan->id], key('loan-files-' . $loan->id))
@endsection
