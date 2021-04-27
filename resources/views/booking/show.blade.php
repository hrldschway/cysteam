@extends('layouts.admin')

@section('title', 'Show Booking')

@section('breadcrumb-items')
    <li class="breadcrumb-item">
        <a href="{{ route('bookings.index') }}" class="text-primary">Bookings</a>
    </li>
    <li class="breadcrumb-item">
        <a class="text-muted">Booking Details</a>
    </li>
@endsection

@section('content')
    <!--begin::Card-->
    <div class="d-flex justify-content-end">
        <a href="{{ route('bookings.bookingReport', $booking->id) }}" class="btn btn-primary font-weight-bolder m-2">
            <i class="icon-xl la la-receipt"></i> Print
        </a>
    </div>
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Booking Details
                </h3>
            </div>
            <div class="card-toolbar">
                <!--begin::Button-->
                <a href="{{ route('bookings.edit', $booking->id) }}" class="btn btn-primary font-weight-bolder m-2">
                    <i class="icon-xl la la-pencil" text-success mr-5></i>
                </a>

                <form class="d-inline" action="{{ route('bookings.destroy', $booking->id)}}" method="post">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger font-weight-bolder m-2" type="submit">
                        <i class="icon-xl la la-trash"></i>
                    </button>
                </form>
                <!--end::Button-->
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
                                        {{ object_get($booking->customer, 'company', null) }}
                                        @if(env('DISTRIBUTOR_POS') == 1)
                                            - ({{ object_get($booking->customer, 'extension_name', null) }})
                                        @else
                                            - ({{ object_get($booking->customer, 'personnel_name', null) }})
                                        @endif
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
                            </tbody>
                        </table>
                        <!--end: Datatable-->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--end::Card-->

    @include('booking.booking_item')

@endsection
