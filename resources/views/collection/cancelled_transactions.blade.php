@extends('layouts.admin')

@section('title', 'Cancelled Transactions')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('collections.index') }}" class="text-muted">Overview</a>
    </li>
@endsection

@section('content')
    @livewire('collection.cancelled-transactions')
@endsection