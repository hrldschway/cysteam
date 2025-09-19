@extends('layouts.admin')

@section('title', 'Purchase Order Items Summary')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <span class="text-muted">Overview</span>
    </li>
@endsection

@section('content')
    @livewire('purchase-order-items.index')
@endsection
