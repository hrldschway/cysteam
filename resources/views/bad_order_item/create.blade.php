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
        <a class="text-muted">Create Bad Order Item</a>
    </li>
@endsection

@section('content')

    @livewire('bad-order-items.form', ['badOrderId' => $badOrder->id], key($user->id))

@endsection
