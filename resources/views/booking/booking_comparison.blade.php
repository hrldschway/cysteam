@extends('layouts.admin')

@section('title', 'Boking')

@section('breadcrumb-items')
<li class="breadcrumb-item">
    <a class="text-muted">Bookings</a>
</li>
@endsection

@section('content')
@livewire('booking.booking-comparison', ['bookingId' => $booking->id])
@endsection
 