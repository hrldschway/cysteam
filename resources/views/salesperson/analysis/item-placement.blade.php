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
        <span class="text-muted">Item Placement</span>
    </li>
@endsection
@section('showDateFilterOnly', true)

@section('content')
    @livewire('salespersons.analysis.item-placement', ['salespersonId' => $salesperson->id])
@endsection