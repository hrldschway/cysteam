@extends('layouts.admin')

@section('title', 'Statement of Accounts')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('collections.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Statement of Accounts</span>
    </li>
@endsection

@section('content')
    @livewire('collection.collection-transactions')
@endsection
