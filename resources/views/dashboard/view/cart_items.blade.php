@extends('layouts.admin')

@section('title', 'Cart Items')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard') }}" class="text-muted">Dashboard</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Overview</span>
    </li>
@endsection

@section('showDateFilter', true)

@section('content')
    @livewire('dashboard.cart-items', ['start' => request()->start, 'end' => request()->end])
@endsection
