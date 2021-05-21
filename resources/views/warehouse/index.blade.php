@extends('layouts.admin')

@section('title', 'Create Warehouse')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Warehouses</a>
    </li>
@endsection

@section('content')

@livewire('warehouse.index')

@endsection


