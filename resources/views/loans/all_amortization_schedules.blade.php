@extends('layouts.admin')

@section('title', 'Loans')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">
            All Amortization Schedules
        </a>
    </li>
@endsection

@section('content')
    @livewire('loans.all-amortization-schedules')
    <div class="dropdown-menu dropdown-menu-right">
        <h6 class="dropdown-header">Status</h6>
        <a class="dropdown-item {{ isset($filters['status']) && $filters['status'] === '' ? 'active' : '' }}" href="#" wire:click.prevent="$set('filters.status', '')">All</a>
        <a class="dropdown-item {{ isset($filters['status']) && $filters['status'] === 'paid' ? 'active' : '' }}" href="#" wire:click.prevent="$set('filters.status', 'paid')">Paid</a>
        <a class="dropdown-item {{ isset($filters['status']) && $filters['status'] === 'unpaid' ? 'active' : '' }}" href="#" wire:click.prevent="$set('filters.status', 'unpaid')">Unpaid</a>
    </div>
@endsection
