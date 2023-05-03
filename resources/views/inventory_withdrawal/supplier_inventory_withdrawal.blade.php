@extends('layouts.admin')

@section('title', 'Suppliers List')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('inventoryWithdrawals.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('inventoryWithdrawals.suppliersList') }}" class="text-muted">Suppliers</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Suppliers Inventory Withdrawal</span>
    </li>
@endsection
@section('showDateFilter', true)

@section('content')
    @livewire('inventory-withdrawals.supplier-inventory-withdrawals', ['supplierId' => $supplier->id])
@endsection