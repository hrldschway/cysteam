@extends('layouts.admin')

@section('title', 'Add Item')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
      <a href="{{ route('receiptEntries.index') }}" class="text-primary">Receipt Entries</a>
    </li>
    <li class="breadcrumb-item">
      <a href="{{ route('receiptEntries.receiptEntry', $purchaseOrder->id) }}" class="text-primary">Receipt Entry</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Add Purchase Order Item</a>
    </li>
@endsection

@section('content')
    {{-- @livewire('purchase-request-items.form', ['purchaseRequestId' => $purchaseRequest->id], key('purchase-request-' . $purchaseRequest->id)) --}}
    @livewire('receipt-entries.add-item', ['purchaseOrderId' => $purchaseOrder->id, 'supplierId' => $purchaseOrder->supplier->id])
@endsection
