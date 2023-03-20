@extends('layouts.admin')

@section('title', 'Attach Inventory Withdrawal')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('inventoryWithdrawalGroups.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('inventoryWithdrawalGroups.show', $inventoryWithdrawalGroup->id) }}" class="text-primary">Inventory Withdrawal Group Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Attach Inventory Withdrawal</a>
    </li>
@endsection

@section('content')
    <x-attach-form-group :items="$inventoryWithdrawals" :parentModel="$inventoryWithdrawalGroup" :modelName="'InventoryWithdrawal'" :attachMode="'multiple'" 
        :routeName="'inventoryWithdrawalGroups.attachInventoryWithdrawalStore'" :routeParameters="$inventoryWithdrawalGroup->id"/>
@endsection
