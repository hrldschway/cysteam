@extends('layouts.admin')

@section('title', 'Add Inventory Withdrawal Item')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('inventoryWithdrawals.index') }}" class="text-primary">Inventory Withdrawals</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('inventoryWithdrawals.show', $inventoryWithdrawal->id) }}" class="text-primary">Inventory Withdrawal Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Edit Inventory Withdrawal Item</a>
    </li>
@endsection

@section('content')
    @livewire('inventory-withdrawal-items.form', ['inventoryWithdrawalId' => $inventoryWithdrawal->id, 'inventoryWithdrawalItemId' => $inventoryWithdrawalItem->id], key($user->id))
@endsection
