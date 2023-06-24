@extends('layouts.admin')

@section('title', 'Items')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('merchandisers.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('merchandisers.show', $merchandiser->id) }}" class="text-muted">{{ $merchandiser->user->name }}</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('merchandisers.customers', $merchandiser->id) }}" class="text-muted">
            Customers
        </a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">
            {{ $merchandiserCustomer->customer->name }}
        </span>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Items</span>
    </li>
@endsection

@section('content')
    @livewire('merchandisers.customers.items.index', ['merchandiserCustomerId' => $merchandiserCustomer->id])
@endsection