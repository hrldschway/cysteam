@extends('layouts.admin')

@section('title', 'Batch Deliveries')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('deliveries.index') }}" class="text-primary">Deliveries</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Batch Deliveries</a>
    </li>
@endsection

@section('content')

@livewire('batch-deliveries.index')

@endsection
