@extends('layouts.admin')

@section('title', 'Show Booking')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('bookings.index') }}" class="text-primary">Overview</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Booking Details</a>
    </li>
@endsection

@section('content')
    <!--begin::Card-->
    <div class="d-flex justify-content-end">
        <a href="{{ route('bookings.bookingReport', $booking->id) }}" class="btn btn-primary m-2">
            <i class="icon-xl la la-eye"></i>
            @if ($booking->booking_module == 'Booking')
                View Booking Report
            @elseif ($booking->booking_module == 'Quotation')
                Print Quotation
            @else
                View Booking Report
            @endif
        </a>
        @if ($booking->cart()->exists())
            <a href="{{ route('bookings.bookingCartComparison', $booking->id) }}" class="btn btn-primary m-2">
                <i class="icon-xl la la-eye"></i> View Booking to Cart Comparison
            </a>
        @endif
    </div>
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Booking Details
                </h3>
            </div>
            <div class="card-toolbar">
                @if ($booking->cart)
                    <a href="{{ route('reports.receiptDetail', $booking->cart->id) }}"
                        class="btn btn-primary font-weight-bolder" target="_blank" data-toggle="tooltip"
                        title="View Receipt">
                        <i class="icon-xl fas fa-receipt ml-1"></i>
                    </a>
                    <a href="{{ route('bookings.edit', $booking->id) }}" class="btn btn-primary font-weight-bolder m-2">
                        <i class="icon-xl la la-pencil"></i>
                    </a>
                @else
                    <form class="d-inline" action="{{ route('bookings.destroy', $booking->id) }}" method="post">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-delete-booking font-weight-bolder m-2" type="submit">
                            <i class="icon-xl la la-trash"></i>
                        </button>
                    </form>
                @endif
            </div>
        </div>
        <div class="card-body">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-sm-12">
                        <!--begin: Datatable-->
                        <table
                            class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                            <tbody>
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted">Customer</span>
                                    </td>
                                    <td>
                                        <a href="{{ route('customers.show', $booking->customer_id) }}">
                                            {{ object_get($booking->customer, 'name', null) }}
                                        </a>
                                    </td>
                                </tr>

                                @if ($booking->si_number)
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted">SI No.</span>
                                        </td>
                                        <td>
                                            {{ $booking->si_number }}
                                        </td>
                                    </tr>
                                @endif

                                @if ($booking->dr_number)
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted">DR No.</span>
                                        </td>
                                        <td>
                                            {{ $booking->dr_number }}
                                        </td>
                                    </tr>
                                @endif

                                @if ($booking->trucking)
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted">Trucking</span>
                                        </td>
                                        <td class="d-flex align-items-center">
                                            <span class="mr-5">
                                                <a href="{{ route('truckings.show', $booking->trucking_id) }}">
                                                    {{ object_get($booking->trucking, 'name', null) }}
                                                </a>
                                            </span>
                                            <form action="{{ route('bookings.removeTrucking', $booking->id) }}"
                                                method="POST">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" id="remove-trucking" class="btn btn-sm btn-danger">
                                                    Remove Trucking
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endif

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted">Sales Discount Amount</span>
                                    </td>
                                    <td>
                                        @money($booking->sales_discount_amount ?? 0, 'PHP')
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted">Total Item Discount Amount</span>
                                    </td>
                                    <td>
                                        @money($booking->item_discount_amount ?? 0, 'PHP')
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted">Estimated Total Payment</span>
                                    </td>
                                    <td>
                                        @money($booking->total_payment ?? 0, 'PHP')
                                    </td>
                                </tr>

                                @if ($booking->cart)
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted">Total Payment</span>
                                        </td>
                                        <td>
                                            @money($booking->cart->total_sales ?? 0, 'PHP')
                                        </td>
                                    </tr>
                                @endif

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted">No. of Item</span>
                                    </td>
                                    <td>
                                        {{ $totalBookingItems }}
                                    </td>
                                </tr>

                                @if ($booking->delivery_date)
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted">Delivery Date</span>
                                        </td>
                                        <td>
                                            {{ date('F j, Y', strtotime($booking->delivery_date)) }}
                                        </td>
                                    </tr>
                                @endif

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted">Date Created</span>
                                    </td>
                                    <td>
                                        {{ Carbon\Carbon::parse($booking->created_at)->format('F j, Y h:i:s A') }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <!--end: Datatable-->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--end::Card-->
    @if ($booking->booking_module == 'Booking')
        <div class="d-flex justify-content-end">
            <a href="{{ route('bookings.booking', $booking->id) }}" class="btn btn-primary mx-2 mb-4">
                Show Booking Comparison
            </a>
        </div>
    @endif

    @if ($booking->booking_module == 'Quotation')
        <div class="d-flex justify-content-end">
            <a href="{{ route('bookings.quotationToBooking', $booking->id) }}" class="btn btn-primary mx-2 mb-4">
                Convert Quotation to Booking
            </a>
        </div>
    @endif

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
