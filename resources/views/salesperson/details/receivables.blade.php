@extends('layouts.admin')

@section('title', 'Receivables')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('salespersons.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('salespersons.show', $salesperson->id) }}" class="text-muted">{{ $salesperson->user->name }}</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Account Receivables</span>
    </li>
@endsection

@section('content')
    @livewire('salespersons.receivables.index', ['salespersonId' => $salesperson->id])
@endsection
