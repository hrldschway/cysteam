@extends('layouts.admin')

@section('title', 'Show Supplier')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('suppliers.index') }}" class="text-muted">
            Overview
        </a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">
            Supplier Details
        </span>
    </li>
@endsection

@section('content')
    @livewire('supplier.details', ['supplierId' => $supplier->id])
@endsection
