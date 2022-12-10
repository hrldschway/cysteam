@extends('layouts.admin')

@section('title', 'Add Collateral')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('borrowers.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('borrowers.show', $borrower->id) }}" class="text-primary">
            {{ $borrower->customer->name }}
        </a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Create Collateral</a>
    </li>
@endsection

@section('content')
	@livewire('borrowers.collateral-form', ['borrowerId' => $borrower->id])
@endsection

