@extends('layouts.admin')

@section('title', 'Inventory Valuation')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <span class="text-muted">Overview</span>
    </li>
@endsection

@section('content')
    @livewire('inventory-valuation')
@endsection
