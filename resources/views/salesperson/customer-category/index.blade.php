@extends('layouts.admin')

@section('title', 'Salesperson Customer Categories')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('salespersons.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Salesperson Customer Categories</span>
    </li>
@endsection

@section('content')
    @livewire('salespersons.customer-categories.index')
@endsection