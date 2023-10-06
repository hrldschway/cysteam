@extends('layouts.admin')

@section('title', 'Sales Return')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <span class="text-muted">Overview</span>
    </li>
@endsection

@section('content')
    @livewire('sales-returns.index')
@endsection
