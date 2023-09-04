@extends('layouts.admin')

@section('title', 'Show Asset')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('assets.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('assets.show', [$asset->id, 'selectedNav' => 'expenses']) }}" class="text-muted">
            {{ $asset->name }}
        </a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Asset Expense Details</span>
    </li>
@endsection

@section('content')
    @livewire('assets.expenses.details', ['assetId' => $asset->id, 'expenseId' => $expense->id])
@endsection