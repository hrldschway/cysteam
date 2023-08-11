@extends('layouts.admin')

@section('title', 'Show Bad Order')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('badOrders.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Bad Order Details</span>
    </li>
@endsection

@section('content')
    @livewire('bad-orders.cart-item.cart-item', ['badOrderId' => $badOrder->id])
@endsection