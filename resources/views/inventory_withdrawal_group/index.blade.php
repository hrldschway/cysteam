@extends('layouts.admin')

@section('title', 'Create Inventory Withdrawal Group')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('inventoryWithdrawals.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Inventory Withdrawal Groups</span>
    </li>
@endsection

@section('content')
    @livewire('inventory-withdrawal-groups.index')
@endsection
