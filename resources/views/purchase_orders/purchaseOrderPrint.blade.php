@extends('layouts.admin')

@section('title', 'Purchase Order Report')

@section('breadcrumb-items')
    <div class="flex no-printme">
        <li class="breadcrumb-item">
            <a href="{{ route('purchaseOrders.show', $purchaseOrder->id) }}" class="text-primary">
                Purchase Order Details
            </a>
        </li>
        <li class="breadcrumb-item">
            <a class="text-muted">
                Print Purchase Order
            </a>
        </li>
    </div>
@endsection

@section('content')
    @livewire('purchase-order.print-view', ['purchaseOrderId' => $purchaseOrder->id], key('purchase-order-print-view-' . $purchaseOrder->id))
@endsection
