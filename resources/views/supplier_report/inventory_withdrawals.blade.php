@extends('layouts.admin')

@section('title', 'All Items')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('supplierReports.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">
            @if(request()->orderBy == 'desc')
                Popular
            @else
                Unpopular
            @endif
            Items
        </span>
    </li>
@endsection

@section('content')
    @livewire('supplier.inventory-withdrawals.index', ['supplierId' => $supplierId])
@endsection