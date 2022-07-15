@extends('layouts.admin')

@section('title', 'Split Inventory')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('inventories.index') }}" class="text-primary">
            Overview
        </a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('inventories.show', $inventory->id) }}" class="text-primary">
            Inventory Details
        </a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Split Inventory</a>
    </li>
@endsection

@section('content')
    @livewire('inventories.split-inventory-form', ['inventoryId' => $inventory->id], key('split-inventory-' . $inventory->id))
@endsection
