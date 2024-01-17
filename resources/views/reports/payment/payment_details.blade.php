@extends('layouts.admin')

@section('title', 'Payment Details')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('reports.payments') }}" class="text-muted">
            Overview
        </a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">
            Payment Details
        </span>
    </li>
@endsection

@section('content')
    @livewire('reports.payments.details', ['paymentId' => $payment->id])
@endsection