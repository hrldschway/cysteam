@extends('layouts.admin')

@section('title', 'Collections')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('salespersons.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('salespersons.show', $salesperson->id) }}" class="text-muted">{{ $salesperson->user->name }}</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Analysis</span>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Comparative Sales Per Item</span>
    </li>
@endsection

@section('content')
    @livewire('salespersons.analysis.items-sales-comparison', ['salespersonId' => $salesperson->id])
@endsection