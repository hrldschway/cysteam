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
                Purchase Order Report
            </a>
        </li>
    </div>
@endsection

@section('content')
    @livewire('purchase-orders.material-receiving-report-index', ['purchaseOrderId' => $purchaseOrder->id], key('purchase-order-' . $purchaseOrder->id . '-material-receiving-report'))
@endsection
