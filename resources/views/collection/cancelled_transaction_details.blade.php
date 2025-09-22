@extends('layouts.admin')

@section('title', 'Cancelled Transaction Details')

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('collections.index') }}" class="text-muted">Collections</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('collections.getCancelledTransactions') }}" class="text-muted">Cancelled Transactions</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Details</span>
    </li>
@endsection

@section('content')
    @livewire('collection.cancelled-transaction-details', ['id' => $id])
@endsection