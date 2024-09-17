@extends('layouts.admin')

@section('title', 'Subscription Payment Details')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('subscriptionPayments.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Subscription Payment Details</span>
    </li>
@endsection

@section('content')
    @livewire('subscription-payments.details', ['subscriptionPaymentId' => $subscriptionPayment->id])
@endsection