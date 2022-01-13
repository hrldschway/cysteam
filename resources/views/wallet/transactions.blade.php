@extends('layouts.admin')

@section('title', 'wallet')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('wallets.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Transactions</a>
    </li>
@endsection

@section('content')
    @livewire('wallet.transactions', ['walletId' => $wallet->id])
@endsection