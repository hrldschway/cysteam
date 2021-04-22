@extends('layouts.admin')

@section('title', 'Add Supplier Item')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('suppliers.index') }}" class="text-primary">Suppliers</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('suppliers.show', $supplier->id) }}" class="text-primary">{{ $supplier->name }}</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Create Supplier Item</a>
    </li>
@endsection

@section('content')
    @livewire('supplier-items.form', 
        ['supplier' => $supplier->id], 
        key(time() . '-supplier-item-' . $supplier->id))
@endsection
