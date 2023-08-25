@extends('layouts.admin')

@section('title', 'Network Flow Operation Board View')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('receipts.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Network Flow Operation Board View</span>
    </li>
@endsection

@section('content')
    @livewire('receipt.nfo-board.types')
@endsection
