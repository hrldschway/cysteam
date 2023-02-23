@extends('layouts.admin')

@section('title', 'Loan Collection Details')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a href="{{ route('lendingDashboards.accountsOverview') }}" class="text-primary">
        Accounts Overview
    </a>
</li>
<li class="breadcrumb-item">
    <a class="text-muted">
        List of Borrowers
    </a>
</li>
@endsection

@section('content')
@livewire('lending-dashboard.loan-status')
@endsection
