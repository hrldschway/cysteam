@extends('layouts.admin')

@section('title', 'Collection')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('collections.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('collections.transactions', $customer->id) }}" class="text-muted">Transactions</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Groups</span>
    </li>
@endsection

@section('content')

@livewire('collection.collection-groups.index', ['customerId' => $customer->id])

@endsection