@extends('layouts.admin')

@section('title', 'Add Batch Delivery')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('batchDeliveries.index') }}" class="text-muted">Batch Deliveries</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-primary">Edit Batch Delivery</a>
    </li>
@endsection

@section('content')

    @livewire('batch-deliveries.form', ['batchDeliveryId' => $batchDelivery->id],key($user->id))

@endsection
