@extends('layouts.admin')

@section('title', 'Add Batch Delivery')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('deliveries.index') }}" class="text-muted">Deliveries</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-primary">Create Batch Delivery</a>
    </li>
@endsection

@section('content')

    @livewire('batch-deliveries.form', key($user->id))

@endsection
