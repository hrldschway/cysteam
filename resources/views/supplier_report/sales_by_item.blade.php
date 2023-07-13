@extends('layouts.admin')

@section('title', 'Sales by Item')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('supplierReports.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">
            Sales by Item
        </span>
    </li>
@endsection

@section('content')
    @livewire('supplier.sales-by-item.index', ['supplierId' => $supplierId])
@endsection