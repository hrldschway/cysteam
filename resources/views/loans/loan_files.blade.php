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
            {{ $loan->borrower->personnel_name ?? $loan->borrower->company }}
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('loans.show', $loan->id) }}" class="text-primary">
            Loan Details
        </a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">
            Loan Files
        </a>
    </li>
@endsection

@section('content')
    @livewire('loan-files.index', ['loanId' => $loan->id], key('loan-files-' . $loan->id))
@endsection
