@extends('layouts.admin')

@section('title', 'Collection')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('payables.index') }}">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Payable Transactions</a>
    </li>
@endsection

@section('content')
    {{-- @livewire('payable-transactions.index') --}}
    @livewire('payable-transactions.overview')
@endsection