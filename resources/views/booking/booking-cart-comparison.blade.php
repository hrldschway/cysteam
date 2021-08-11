@extends('layouts.admin')

@section('title', 'Booking to Cart Comparison')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('bookings.index') }}" class="text-primary">Bookings</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('bookings.show', $booking->id) }}" class="text-primary">Booking Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Booking to Cart Comparison</a>
    </li>
@endsection

@section('content')
    @livewire('bookings.booking-cart-comparison', ['bookingId' => $booking->id])
@endsection
 