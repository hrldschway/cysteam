@extends('layouts.admin')

@section('title', 'Subscription Payments')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a class="text-muted">Overview</a>
    </li>
@endsection

@section('content')
    @livewire('subscription-payments.index')
@endsection