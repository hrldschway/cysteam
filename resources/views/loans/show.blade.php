@extends('layouts.admin')

@section('title', 'Loan Details')

@section('breadcrumb-items')
    @if ($isFromDashboard)
        <li class="breadcrumb-item">
            <a href="{{ route('dashboard') }}" class="text-muted">
                Dashboard
            </a>
        </li>
        <li class="breadcrumb-item">
            <a href="{{ route('loans.processingLoans', 
                ['filter' => 'range', 'start' => Carbon\Carbon::now()->startOfMonth()->format('Y-m-d'), 'end' => Carbon\Carbon::now()->endOfMonth()->format('Y-m-d')]) }}" 
                class="text-muted">
                Processing Loans
            </a>
        </li>
    @else
        <li class="breadcrumb-item">
            <a href="{{ route('borrowers.index') }}" class="text-muted">
                Overview
            </a>
        </li>
        <li class="breadcrumb-item">
            <a href="{{ route('borrowers.show', $loan->borrower->id) }}" class="text-muted">
                {{ $loan->borrower->name ?? $loan->borrower->company }}
            </a>
        </li>
    @endif
    <li class="breadcrumb-item">
        <span class="text-muted">
            Loan Details
        </span>
    </li>
@endsection

@section('content')
    @livewire('loans.loan-details', ['loanId' => $loan->id], key('loan-details-' . $loan->id))
@endsection
