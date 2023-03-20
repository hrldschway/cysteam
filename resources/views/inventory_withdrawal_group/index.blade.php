@extends('layouts.admin')

@section('title', 'Create Inventory Withdrawal Group')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Overview</a>
    </li>
@endsection

@section('content')

@livewire('inventory-withdrawal-group.index')

@endsection
