@extends('layouts.admin')

@section('title', 'Add Batch Delivery')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('batchDeliveries.index') }}" class="text-primary">Batch Deliveries</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('batchDeliveries.show', $batchDelivery->id) }}" class="text-primary">Batch Delivery Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Edit Batch Delivery</a>
    </li>
@endsection

@section('content')

    @livewire('batch-deliveries.form', ['batchDeliveryId' => $batchDelivery->id],key($user->id))

@endsection
