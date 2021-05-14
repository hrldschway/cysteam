@extends('layouts.admin')

@section('title', 'Create Inventory Count Discrepancies')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Create Inventory Count Discrepancies</a>
    </li>
@endsection

@section('content')
    @livewire('inventory-count-discrepancies.form', 
        key('inventory-count-discrepancies-' . auth()->user()->id))
@endsection
