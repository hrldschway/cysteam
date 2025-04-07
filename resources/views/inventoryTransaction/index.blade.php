@extends('layouts.admin')

@section('title', 'Inventory Transactions')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Overview</a>
    </li>
@endsection

@section('content')
    @livewire('inventory-transactions.inventory-transaction-list')
@endsection
