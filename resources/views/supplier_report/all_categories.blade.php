@extends('layouts.admin')

@section('title', 'All Customers')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('supplierReports.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">
            Top Categories
        </span>
    </li>
@endsection

@section('content')
    @livewire('supplier.all-categories.index', ['supplierId' => $supplierId])
@endsection