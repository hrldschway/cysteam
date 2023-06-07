@extends('layouts.admin')

@section('title', 'Show Customer')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('customers.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Customer Details</span>
    </li>
@endsection

@section('content')
    @livewire('customer.customer-details', ['customerId' => $customer->id])
@endsection

