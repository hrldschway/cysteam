@extends('layouts.admin')

@section('title', 'Add Booking Item')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('bookings.index') }}" class="text-primary">Bookings</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('bookings.show', $booking->id) }}" class="text-primary">Booking Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Create Booking Item</a>
    </li>
@endsection

@section('content')

    @livewire('bookings.booking-items.form', ['bookingId' => $booking->id], key($user->id))

@endsection
