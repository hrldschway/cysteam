@extends('layouts.admin')

@section('title', 'Statement of Accounts')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('collections.index') }}" class="text-dark">Collections</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Statement of Accounts</a>
    </li>
@endsection

@section('content')
    @livewire('collection.statement-of-accounts')
@endsection