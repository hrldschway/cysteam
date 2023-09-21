@extends('layouts.admin')

@section('title', 'Payable')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('payables.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('payables.transactions', [$payable->id, $payableTransaction->id]) }}" class="text-muted">Payable Transactions</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Transaction Details</span>
    </li>
@endsection

@section('content')
    @livewire('payable.transaction-details', ['payableId' => $payable->id, 'payableTransactionId' => $payableTransaction->id])
@endsection