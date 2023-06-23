@extends('layouts.admin')

@section('title', 'Items')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('merchandisers.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('merchandisers.show', $merchandiser->id) }}" class="text-muted">{{ $merchandiser->user->name }}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('merchandisers.purchaseOrders', $merchandiser->id) }}" class="text-muted">
            Purchase Orders
        </a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">
            {{ $merchandiserPurchaseOrder->customer->name }}
        </span>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Purchase Order Items</span>
    </li>
@endsection

@section('content')
    @livewire('merchandisers.purchase-orders.purchase-order-items.index', ['merchandiserPurchaseOrderId' => $merchandiserPurchaseOrder->id])
@endsection