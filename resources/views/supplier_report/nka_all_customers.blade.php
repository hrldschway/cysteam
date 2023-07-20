@extends('layouts.admin')

@section('title', 'NKA All Customers')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('supplierReports.nationalKeyAccounts') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">
            Top Customers
        </span>
    </li>
@endsection

@section('content')
    @livewire('supplier.nka-all-customers.index', ['supplierId' => $supplierId])
@endsection