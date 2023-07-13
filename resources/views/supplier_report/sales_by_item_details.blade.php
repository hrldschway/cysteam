@extends('layouts.admin')

@section('title', 'Sales By Item Details')

@section('showDateFilter', false)

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('supplierReports.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('supplierReports.salesByItem') }}" class="text-muted">
            Sales by Item
        </a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">
            Sales by Item Details
        </span>
    </li>
@endsection

@section('content')
    @livewire('supplier.sales-by-item.details', ['itemId' => $item->id])
@endsection
