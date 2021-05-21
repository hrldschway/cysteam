@extends('layouts.admin')

@section('title', 'Edit Booking Item')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('bookings.index') }}" class="text-primary">Bookings</a>
    </li>
    <li class="breadcrumb-item">
        <a href="{{ route('bookings.show', $booking->id) }}" class="text-primary">Booking Details</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Edit Booking Item</a>
    </li>
@endsection

@section('content')

    @livewire('bookings.booking-items.form', ['bookingId' => $booking->id, 'bookingItemId' => $bookingItem->id], key($user->id))

@endsection
