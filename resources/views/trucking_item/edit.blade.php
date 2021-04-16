@extends('layouts.admin')

@section('title', 'Adjust Trucking Item')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('truckings.index') }}" class="text-primary">Truckings</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('truckings.show', $trucking->id) }}" class="text-primary">Trucking Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Adjust Trucking Item</a>
    </li>
@endsection

@section('content')
    @livewire('trucking-items.form', ['truckingId' => $trucking->id, 
        'truckingItemId' => $truckingItem->id], 
        key(time() . '-trucking-items-' . $truckingItem->id))
@endsection
