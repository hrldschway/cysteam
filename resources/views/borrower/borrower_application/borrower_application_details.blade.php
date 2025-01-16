@extends('layouts.admin')

@section('title', 'Show Loan Application')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('borrowers.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('borrowers.borrowerApplications', $loan->id) }}" class="text-muted">Borrower Applications</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('loans.show', $loan->id) }}" class="text-muted">Loan Details</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Loan Application Details</span>
    </li>
@endsection

@section('content')
    @livewire('borrower-application.details', ['loanId' => $loan->id, 'borrowerApplicationId' => $borrowerApplication->id])
@endsection
