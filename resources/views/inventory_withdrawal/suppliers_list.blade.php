@extends('layouts.admin')

@section('title', 'Suppliers List')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('inventoryWithdrawals.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Suppliers List</span>
    </li>
@endsection

@section('content')
    @livewire('inventory-withdrawals.suppliers-list')
@endsection