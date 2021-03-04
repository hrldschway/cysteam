@extends('layouts.admin')

@section('title', 'Edit Booking Item')

@section('content')

    @livewire('bookings.booking-items.form', ['bookingId' => $booking->id, 'bookingItemId' => $bookingItem->id], key($user->id))

@endsection
