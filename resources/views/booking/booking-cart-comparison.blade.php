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
<div class="col-xl-6">
    <div class="card card-custom card-stretch gutter-b">
        <!--begin::Header-->
        <div class="card-header align-items-center border-0 mt-4">
            <h3 class="card-title align-items-start flex-column">
                <span class="font-weight-bolder text-dark">Booking to Cart Comparison Chart</span>
                <span class="text-muted mt-3 font-weight-bold font-size-sm"></span>
            </h3>
        </div>
        <!--end::Header-->
        <!--begin::Body-->
        <div class="card-body pt-2">
            <div id="booking_comparison_chart" style="height: 280px;"></div>
        </div>
        <!--end::Body-->
    </div>
</div>
@livewire('bookings.booking-cart-comparison', ['bookingId' => $booking->id])
@endsection

@push('scripts')
    <script>
        const chart = new Chartisan({
            el: '#booking_comparison_chart',
            url: "@chart('booking_comparison_chart')" + "?bookingId={{ $booking->id }}",
            hooks: new ChartisanHooks()
                .colors(['#F7A8B2', '#90DAD9'])
                .datasets([{
                    type: 'pie',
                    radius: ['40%', '80%']
                }, ])
                .axis(false)
                .tooltip(true)
        });
    </script>
@endpush