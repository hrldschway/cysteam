@extends('layouts.admin')

@section('title', 'Collection Transaction Details')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('collections.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('collections.transactions', $collection->customer->id) }}" class="text-muted">Statement Of Account</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Transaction Details</span>
    </li>
@endsection

@section('content')
    @livewire('collection.transaction-details', ['collectionId' => $collection->id, 'collectionTransactionId' => $collectionTransaction->id])
@endsection
