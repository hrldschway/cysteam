@extends('layouts.admin')

@section('title', 'Payable')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('payables.index') }}" class="text-primary">Payables</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Transactions</a>
    </li>
@endsection

@section('content')
    @livewire('payable.transaction', ['payableId' => $payable->id])
@endsection