@extends('layouts.admin')

@section('title', 'Show Borrower')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('borrowers.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Borrower Details</span>
    </li>
@endsection

@section('quick-search')
    @livewire('borrowers.quick-search')
@endsection

@section('content')
    @livewire('borrowers.borrower-details', ['borrowerId' => $borrower->id])
@endsection
