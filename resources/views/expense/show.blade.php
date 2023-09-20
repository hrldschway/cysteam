@extends('layouts.admin')

@section('title', 'Show Expense')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('expenses.index') }}" class="text-muted">Overview</a>
    </li>
    @if ($expense->trucking)
        <li class="breadcrumb-item">
            <a href="{{ route('truckings.show', $expense->trucking) }}" class="text-muted">Trucking Details</a>
        </li>
    @endif
    <li class="breadcrumb-item">
        <span class="text-muted">Expense Details</span>
    </li>
@endsection

@section('content')
    @livewire('expenses.details', ['expenseId' => $expense->id])
@endsection
