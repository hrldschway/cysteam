@extends('layouts.admin')

@section('title', 'Edit Purchase Order Item')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('purchaseOrders.show', $purchaseOrderItem->purchaseOrder->id) }}" class="text-primary">Purchase Order</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Edit Purchase Order Item</a>
    </li>
@endsection

@section('content')
    @livewire('purchase-order-items.form', [
        'purchaseOrderId' => $purchaseOrder->id,
        'purchaseOrderItemId' => $purchaseOrderItem->id], 
        key('purchase-order-item-' . $purchaseOrderItem->id))
@endsection
