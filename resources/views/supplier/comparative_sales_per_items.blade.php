@extends('layouts.admin_noside')

@section('title', 'Comparative Sales Per Item')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('supplierReports.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Comparative Sales Per Item</span>
    </li>
@endsection

@section('content')
    @livewire('supplier.comparative-sales.items', ['supplierId' => $supplierId])
@endsection