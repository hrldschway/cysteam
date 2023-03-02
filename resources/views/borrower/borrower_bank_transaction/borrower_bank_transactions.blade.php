@extends('layouts.admin')

@section('title', 'Borrower Bank Transactions')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('borrowers.index') }}" class="text-muted">
            Overview
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('borrowers.show', $borrower->id) }}" class="text-muted">
            {{ $borrower->name }}
        </a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Bank Transactions</span>
    </li>
@endsection

@section('content')
    @livewire('borrowers.borrower-bank-transactions', ['borrowerId' => $borrower->id])
@endsection
