@extends('layouts.admin')

@section('title', 'Statement of Accounts')

@section('breadcrumb-items')
	<li class="breadcrumb-item">
		<a class="text-dark" href="{{ route('collections.index') }}">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('collections.statementOfAccounts') }}" class="text-muted">All Transactions</a>
    </li>

	<li class="breadcrumb-item">
        <a  href="{{ route('collections.collectionPerformance') }}">Collection Performance</a>
    </li>
@endsection

@section('content')
    @livewire('collection.statement-of-accounts')
@endsection