@extends('layouts.admin')

@section('title', 'Add Bad Order Item')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('badOrders.index') }}" class="text-primary">Bad Orders</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('badOrders.show', $badOrder->id) }}" class="text-primary">Bad Order Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Edit Bad Order Item</a>
    </li>
@endsection

@section('content')

    @livewire('bad-order-items.form', ['badOrderId' => $badOrder->id, 'badOrderItemId' => $badOrderItem->id], key($user->id))

@endsection
