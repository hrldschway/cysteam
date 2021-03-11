@extends('layouts.admin')

@section('title', 'Show Trucking')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a href="{{ route('truckings.index') }}" class="text-muted">Truckings</a>
</li>
<li class="breadcrumb-item">
    <a class="text-primary">Trucking Details</a>
</li>
@endsection

@section('content')
    @livewire('trucking.show', ['truckingId' => $trucking->id])
@endsection

