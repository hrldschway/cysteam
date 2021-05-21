@extends('layouts.admin')

@section('title', 'Show Trucking')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('truckings.index') }}" class="text-primary">Truckings</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Trucking Details</a>
    </li>
@endsection

@section('content')
    @livewire('trucking.show', ['truckingId' => $trucking->id])
@endsection

