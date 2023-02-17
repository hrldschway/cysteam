@extends('layouts.admin')

@section('title', 'Collection')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('collections.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Transactions</span>
    </li>
@endsection

@section('content')

    @livewire('collection.transaction', ['collectionId' => $collection->id])

@endsection
