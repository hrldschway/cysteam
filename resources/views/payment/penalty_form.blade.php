@extends('layouts.admin')

@section('title', 'Collect')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('collections.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('collections.transactions', $collection->customer->id) }}" class="text-muted">
            {{ $collection->customer->name }} SOA
        </a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Make Penalty Payment</span>
    </li>
@endsection

@section('content')
    @livewire(
        'payment.penalty-form',
        [
            'collectionId' => $collection->id,
            'collectionTransactionId' => $collectionTransaction->id,
        ],
        key('penalty-collection-transaction-{{ $collectionTransaction->id }}')
    )
@endsection
