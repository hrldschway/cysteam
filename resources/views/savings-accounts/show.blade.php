@extends('layouts.admin')

@section('title', 'Savings Account Details')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('savings-accounts.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Savings Account Details</span>
    </li>
@endsection

@section('content')
    @livewire('savings-accounts.savings-account-details', ['accountId' => $savingsAccount->id])
    @livewire('savings-accounts.savings-account-deposit')
    @livewire('savings-accounts.savings-account-withdrawal')
@endsection
