@extends('layouts.admin')

@section('title', 'Collections')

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
        <span class="text-muted">Comparative Sales Per Customer</span>
    </li>
@endsection

@section('content')
    @livewire('salespersons.analysis.customers-sales-comparison', ['salespersonId' => $salesperson->id])
@endsection