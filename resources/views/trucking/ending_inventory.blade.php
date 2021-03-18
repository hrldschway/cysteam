@extends('layouts.admin')

@section('title', 'Trucking Ending Inventory')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('truckings.index') }}" class="text-muted">Truckings</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('truckings.show', $trucking->id) }}" class="text-muted">Trucking Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-primary">Trucking Ending Inventory</a>
    </li>
@endsection

@section('content')
    @livewire('trucking.trucking-item.index', ['truckingId' => $trucking->id])
@endsection
