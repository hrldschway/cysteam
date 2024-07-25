@extends('layouts.admin')

@section('title', 'Collection')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('collections.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Statement Of Account</span>
    </li>
@endsection

@section('quick-search')
    @livewire('collection.quick-search')
@endsection

@section('content')
    @livewire('collection.transaction', ['collectionId' => $collection->id])
@endsection
