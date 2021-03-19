@extends('layouts.admin')

@section('title', 'Batch Deliveries')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('deliveries.index') }}" class="text-muted">Deliveries</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-primary">Batch Deliveries</a>
    </li>
@endsection

@section('content')

@livewire('batch-deliveries.index')

@endsection
