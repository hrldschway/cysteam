@extends('layouts.admin')

@section('title', 'Purchase Orders')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('receiptEntries.index') }}" class="text-primary">Receipt Entries</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Receipt Entry</a>
    </li>
@endsection

@section('content')
    @livewire('purchase-orders.receipt-entry', ['purchaseOrderId' => $purchaseOrder->id])
@endsection
