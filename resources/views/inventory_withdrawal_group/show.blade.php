@extends('layouts.admin')

@section('title', 'Show Inventory Withdrawal Group')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('inventoryWithdrawals.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('inventoryWithdrawalGroups.index') }}" class="text-muted">Inventory Withdrawal Groups</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Inventory Withdrawal Group Details</span>
    </li>
@endsection

@section('content')
    @livewire('inventory-withdrawal-groups.details', ['inventoryWithdrawalGroupId' => $inventoryWithdrawalGroup->id])
@endsection
