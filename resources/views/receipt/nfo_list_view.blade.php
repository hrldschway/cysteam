@extends('layouts.admin')

@section('title', 'Show Pricing')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('receipts.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Network Flow Operation List View</span>
    </li>
@endsection

@section('content')
    @livewire('receipt.nfo-list-view')
@endsection
