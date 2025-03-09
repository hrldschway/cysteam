@extends('layouts.admin')

@section('title', 'Repayment')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('loans.allAmortizationSchedules') }}">
            All Amortization Schedules
        </a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">
            Repayment
        </a>
    </li>
@endsection

@section('content')
    @livewire('payment.repayment-form', ['collectionId' => $collection, 'collectionTransactionId' => $transaction])
@endsection
