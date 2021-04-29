@extends('layouts.admin')

@section('title', 'Boking')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('bookings.index') }}" class="text-primary">Bookings</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('bookings.show', $booking->id) }}" class="text-primary">Booking Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Checkout Booking</a>
    </li>
@endsection

@section('content')
    @livewire('bookings.checkout', ['booking' => $booking->id])
@endsection
 