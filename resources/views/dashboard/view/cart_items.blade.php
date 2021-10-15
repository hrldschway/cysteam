@extends('layouts.admin')

@section('title', 'Cart Items')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard') }}" class="text-primary">Dashboard</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Overview</a>
    </li>
@endsection

@section('content')
    @livewire('dashboard.cart-items', ['start' => request()->start, 'end' => request()->end])
@endsection
