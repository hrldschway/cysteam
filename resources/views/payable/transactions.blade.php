@extends('layouts.admin')

@section('title', 'Payable')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('payables.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Transactions</span>
    </li>
@endsection

@section('content')
    @livewire('payable.transaction', ['payableId' => $payable->id])
@endsection