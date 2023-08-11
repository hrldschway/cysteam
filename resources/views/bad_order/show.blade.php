@extends('layouts.admin')

@section('title', 'Show Bad Order')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('badOrders.index') }}" class="text-muted">Bad Orders</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Bad Order Details</span>
    </li>
@endsection

@section('content')
    @livewire('bad-orders.bad-order-items.bad-order-items', ['badOrderId' => $badOrder->id])
@endsection
