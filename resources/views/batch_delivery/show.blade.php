@extends('layouts.admin')

@section('title', 'Show Batch Delivery')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a href="{{ route('batchDeliveries.index') }}" class="text-primary">Batch Deliveries</a>
</li>
<li class="breadcrumb-item">
    <a class="text-muted">Batch Delivery Details</a>
</li>
@endsection

@section('content')
    @livewire('batch-deliveries.show', ['batchDeliveryId' => $batchDelivery->id])
@endsection

