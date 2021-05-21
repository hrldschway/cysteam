@extends('layouts.admin')

@section('title', 'Add Booking')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('bookings.index') }}" class="text-primary">Bookings</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Create Booking</a>
    </li>
@endsection

@section('content')

    @livewire('bookings.form', key('booking-id-' . $booking->id))

@endsection
