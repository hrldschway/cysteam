@extends('layouts.admin')

@section('title', 'Salesperson Target Sales')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('salespersons.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Salesperson Target Sales</span>
    </li>
@endsection

@section('content')
    @livewire('salespersons.target-sales.index')
@endsection