@extends('layouts.admin')

@section('title', 'Borrower')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('borrowers.index') }}" class="text-primary">
            Overview
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('borrowers.show', $borrower->id) }}" class="text-primary">
            {{ $borrower->personnel_name ?? $borrower->company }}
        </a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Borrower Loan Files</a>
    </li>
@endsection

@section('content')
    @livewire('borrowers.loanfiles-index', ['borrowerId' => $borrower->id])
@endsection
