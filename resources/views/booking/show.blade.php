@extends('layouts.admin')

@section('title', 'Show Booking')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('bookings.index') }}" class="text-muted">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <span class="text-muted">Booking Details</span>
    </li>
@endsection

@section('content')
    @livewire('bookings.show', ['bookingId' => $booking->id], key('show-booking-' . $booking->id))
    @livewire('bookings.booking-item-index', ['bookingId' => $booking->id], key('booking-items-' . $booking->id))
@endsection

@push('scripts')
    <script>
        $(document).ready(function(e) {
            $('.btn-delete-booking').on('click', function(e) {
                var form = $(this).closest("form");
                e.preventDefault();
                Swal.fire({
                    title: "Are you sure?",
                    text: "Delete Booking!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Yes",
                    cancelButtonText: "Cancel",
                    reverseButtons: true
                }).then(function(result) {
                    if (result.value) {
                        form.submit();
                    }
                });
            });
        });
    </script>
    <script>
        $(document).ready(function(e) {
            $('#remove-trucking').on('click', function(e) {
                var form = $(this).closest("form");
                e.preventDefault();
                Swal.fire({
                    title: "Remove Trucking",
                    text: "Are you sure?",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Yes",
                    cancelButtonText: "Cancel",
                    reverseButtons: true
                }).then(function(result) {
                    if (result.value) {
                        form.submit();
                    }
                });
            });
        });
    </script>
@endpush
