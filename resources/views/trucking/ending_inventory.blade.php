@extends('layouts.admin')

@section('title', 'Trucking Ending Inventory')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('truckings.index') }}" class="text-primary">Truckings</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('truckings.show', $trucking->id) }}" class="text-primary">Trucking Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Trucking Ending Inventory</a>
    </li>
@endsection

@section('content')
    @livewire('trucking.trucking-item.index', ['truckingId' => $trucking->id])
@endsection
