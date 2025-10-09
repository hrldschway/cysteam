@extends('layouts.admin')

@section('title', 'Receipt Number Logs')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <span class="text-muted">Overview</span>
    </li>
@endsection

@section('content')
    @livewire('receipt-number-logs.index')
@endsection