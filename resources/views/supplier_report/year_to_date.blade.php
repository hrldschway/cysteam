@extends('layouts.admin_noside')

@section('title', 'Year To Date')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('supplierReports.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">
            Year To Date
        </span>
    </li>
@endsection

@section('content')
    @livewire('supplier.year-to-date.index', ['supplierId' => $supplierId])
@endsection