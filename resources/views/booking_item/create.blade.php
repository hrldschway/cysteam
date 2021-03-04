@extends('layouts.admin')

@section('title', 'Add Booking Item')

@section('content')

    @livewire('bookings.booking-items.form', ['bookingId' => $booking->id], key($user->id))

@endsection
