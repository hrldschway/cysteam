@extends('layouts.admin')

@section('title', 'Edit Booking')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('bookings.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('bookings.show', $booking->id) }}" class="text-primary">Booking Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Edit Booking</a>
    </li>
@endsection

@section('content')
    @livewire('bookings.form', ['booking' => $booking->id], key('booking-id-' . $booking->id))
@endsection
