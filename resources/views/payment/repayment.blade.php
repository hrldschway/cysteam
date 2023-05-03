@extends('layouts.admin')

@section('title', 'Collect')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('collections.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('collections.transactions', $collection->id) }}" class="text-primary">
            {{ $collection->customer->name }} SOA
        </a>
    </li>
    {{-- <li class="breadcrumb-item">
        <a href="{{ route('collections.payments', $collection->id) }}" class="text-primary">
            Payments
        </a>
    </li> --}}
    <li class="breadcrumb-item">
        <a class="text-muted">Make Rrepayment</a>
    </li>
@endsection

@section('content')
    @livewire(
        'payment.repayment-form',
        [
            'collectionId' => $collection->id,
            'collectionTransactionId' => $collectionTransaction->id,
        ],
        key('collection-transaction-{{ $collectionTransaction->id }}')
    )
@endsection
