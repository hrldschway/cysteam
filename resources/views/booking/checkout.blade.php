@extends('layouts.admin')

@section('title', 'Boking')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('bookings.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('bookings.show', $booking->id) }}" class="text-muted">Booking Details</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('bookings.booking', $booking->id) }}" class="text-muted">Booking Comparison</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Checkout Booking</span>
    </li>
@endsection

@section('content')
    @livewire('bookings.checkout', ['booking' => $booking->id])
@endsection
 