@extends('layouts.admin')

@section('title', 'Edit Supplier Item')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('suppliers.index') }}" class="text-primary">Suppliers</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('suppliers.show', $supplier->id) }}" class="text-primary">{{ $supplier->name }}</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Edit Supplier Item</a>
    </li>
@endsection

@section('content')
    @livewire('supplier-items.form', 
        ['from' => $from, 'purchaseOrderId' => $purchaseOrderId, 'supplier' => $supplier->id, 'supplierItem' => $supplierItem->id], 
        key(time() . '-supplier-item-' . $supplier->id))
@endsection
