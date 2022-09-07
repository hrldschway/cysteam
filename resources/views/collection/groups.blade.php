@extends('layouts.admin')

@section('title', 'Collection')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('collections.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('collections.transactions', $customer->id) }}" class="text-primary">Collection Transactions</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Groups</a>
    </li>
@endsection

@section('content')

@livewire('collection.collection-groups.index', ['customerId' => $customer->id])

@endsection