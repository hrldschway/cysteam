@extends('layouts.admin')

@section('title', 'Salesperson Item Placement')

@section('breadcrumb-items')
    @if(!auth()->user()->hasExactRoles('Agent'))
        <li class="breadcrumb-item">
            <a href="{{ route('salespersons.index') }}" class="text-muted">Overview</a>
        </li>
    @endif
    <li class="breadcrumb-item">
        <a href="{{ route('salespersons.dashboard', $salesperson->id) }}" class="text-muted">{{ $salesperson->user->name }}</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Analysis</span>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('salespersons.itemPlacement', $salesperson->id) }}" class="text-muted">Item Placement</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Total Customers Placement</span>
    </li>
@endsection

@section('content')
    @livewire('salespersons.analysis.total-customers-placement', ['salespersonId' => $salesperson->id, 'itemId' => $item->id])
@endsection