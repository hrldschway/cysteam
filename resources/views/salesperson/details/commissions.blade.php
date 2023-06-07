@extends('layouts.admin')

@section('title', 'Commissions')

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
        <span class="text-muted">Commissions</span>
    </li>
@endsection

@section('content')
    @livewire('salespersons.commissions.index', ['salespersonId' => $salesperson->id])
@endsection
