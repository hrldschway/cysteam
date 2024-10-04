@extends('layouts.admin')

@section('title', 'Subscription Payments')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <span class="text-muted">Overview</span>
    </li>
@endsection

@section('content')
    @livewire('subscription-payments.index')
@endsection