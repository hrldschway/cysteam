@extends('layouts.admin')

@section('title', 'Booking & Cart Comparison')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('bookings.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('bookings.show', $booking->id) }}" class="text-muted">Booking Details</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Booking Comparison</span>
    </li>
@endsection

@section('content')
    @livewire('booking.booking-comparison', ['bookingId' => $booking->id])
@endsection
 