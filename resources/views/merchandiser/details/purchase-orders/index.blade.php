@extends('layouts.admin')

@section('title', 'Purchase Orders')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('merchandisers.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('merchandisers.show', $merchandiser->id) }}" class="text-muted">{{ $merchandiser->user->name }}</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Purchase Orders</span>
    </li>
@endsection

@section('content')
    @livewire('merchandisers.purchase-orders.index', ['merchandiserId' => $merchandiser->id])
@endsection