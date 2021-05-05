@extends('layouts.admin')

@section('title', 'Trucking')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Inventory Adjustments</a>
</li>
@endsection

@section('content')

@livewire('inventory-adjustments.index')

@endsection
