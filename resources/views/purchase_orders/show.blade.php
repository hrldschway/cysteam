@extends('layouts.admin')

@section('title', 'Show Purchase Order')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('purchaseOrders.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Purchase Order Details</span>
    </li>
@endsection

@section('content')
    @livewire('purchase-orders.details', ['purchaseOrderId' => $purchaseOrder->id])
@endsection
