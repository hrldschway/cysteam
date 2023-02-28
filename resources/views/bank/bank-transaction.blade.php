@extends('layouts.admin')

@section('title', 'Bank Transaction')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('banks.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Bank Transactions</span>
    </li>
@endsection

@section('content')
    @livewire('bank.details', ['bankId' => $bank->id])
@endsection