<div wire:poll="refresh">
    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Booking Details
                </h3>
            </div>
            <div class="card-toolbar">
                @if ($booking->booking_module == 'Quotation')
                    <a href="{{ route('bookings.print', $booking->id) }}" target="_blank" class="btn btn-sm btn-primary mr-2">
                        <i class="icon-md la la-receipt"></i>
                        Print Quotation
                    </a>
                @else
                    <a href="{{ route('bookings.print', $booking->id) }}" target="_blank" class="btn btn-sm btn-primary mr-2">
                        <i class="icon-md la la-eye"></i>
                        View Booking Report
                    </a>
                @endif
                @if ($booking->cart()->exists())
                    <a href="{{ route('bookings.bookingCartComparison', $booking->id) }}" class="btn btn-sm btn-primary mr-2">
                        <i class="icon-md la la-eye"></i>
                        View Booking to Cart Comparison
                    </a>
                @endif
                @if ($booking->cart)
                    <a wire:click="checkIfHasCartReceipt()"
                        class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1" title="View Receipt" data-toggle="tooltip">
                        <span class="svg-icon svg-icon-primary svg-icon-sm"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Write.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                <polygon points="0 0 24 0 24 24 0 24"/>
                                <path d="M5.85714286,2 L13.7364114,2 C14.0910962,2 14.4343066,2.12568431 14.7051108,2.35473959 L19.4686994,6.3839416 C19.8056532,6.66894833 20,7.08787823 20,7.52920201 L20,20.0833333 C20,21.8738751 19.9795521,22 18.1428571,22 L5.85714286,22 C4.02044787,22 4,21.8738751 4,20.0833333 L4,3.91666667 C4,2.12612489 4.02044787,2 5.85714286,2 Z M10.875,15.75 C11.1145833,15.75 11.3541667,15.6541667 11.5458333,15.4625 L15.3791667,11.6291667 C15.7625,11.2458333 15.7625,10.6708333 15.3791667,10.2875 C14.9958333,9.90416667 14.4208333,9.90416667 14.0375,10.2875 L10.875,13.45 L9.62916667,12.2041667 C9.29375,11.8208333 8.67083333,11.8208333 8.2875,12.2041667 C7.90416667,12.5875 7.90416667,13.1625 8.2875,13.5458333 L10.2041667,15.4625 C10.3958333,15.6541667 10.6354167,15.75 10.875,15.75 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                <path d="M10.875,15.75 C10.6354167,15.75 10.3958333,15.6541667 10.2041667,15.4625 L8.2875,13.5458333 C7.90416667,13.1625 7.90416667,12.5875 8.2875,12.2041667 C8.67083333,11.8208333 9.29375,11.8208333 9.62916667,12.2041667 L10.875,13.45 L14.0375,10.2875 C14.4208333,9.90416667 14.9958333,9.90416667 15.3791667,10.2875 C15.7625,10.6708333 15.7625,11.2458333 15.3791667,11.6291667 L11.5458333,15.4625 C11.3541667,15.6541667 11.1145833,15.75 10.875,15.75 Z" fill="#000000"/>
                            </g>
                        </svg><!--end::Svg Icon--></span>
                    </a>
                    <a href="{{ route('bookings.edit', $booking->id) }}"
                        class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1" title="Update booking" data-toggle="tooltip">
                        <span class="svg-icon svg-icon-primary svg-icon-sm"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Write.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                <rect x="0" y="0" width="24" height="24"/>
                                <path d="M12.2674799,18.2323597 L12.0084872,5.45852451 C12.0004303,5.06114792 12.1504154,4.6768183 12.4255037,4.38993949 L15.0030167,1.70195304 L17.5910752,4.40093695 C17.8599071,4.6812911 18.0095067,5.05499603 18.0083938,5.44341307 L17.9718262,18.2062508 C17.9694575,19.0329966 17.2985816,19.701953 16.4718324,19.701953 L13.7671717,19.701953 C12.9505952,19.701953 12.2840328,19.0487684 12.2674799,18.2323597 Z" fill="#000000" fill-rule="nonzero" transform="translate(14.701953, 10.701953) rotate(-135.000000) translate(-14.701953, -10.701953) "/>
                                <path d="M12.9,2 C13.4522847,2 13.9,2.44771525 13.9,3 C13.9,3.55228475 13.4522847,4 12.9,4 L6,4 C4.8954305,4 4,4.8954305 4,6 L4,18 C4,19.1045695 4.8954305,20 6,20 L18,20 C19.1045695,20 20,19.1045695 20,18 L20,13 C20,12.4477153 20.4477153,12 21,12 C21.5522847,12 22,12.4477153 22,13 L22,18 C22,20.209139 20.209139,22 18,22 L6,22 C3.790861,22 2,20.209139 2,18 L2,6 C2,3.790861 3.790861,2 6,2 L12.9,2 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                            </g>
                        </svg><!--end::Svg Icon--></span>
                    </a>
                @else
                    <form class="d-inline" action="{{ route('bookings.destroy', $booking->id) }}" method="post">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger btn-delete-booking font-weight-bolder m-2" type="submit">
                            <i class="icon-md la la-trash"></i>
                        </button>
                    </form>
                @endif
            </div>
        </div>
        <div class="card-body pt-0">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-sm-12">
                        <!--begin: Datatable-->
                        <table
                            class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                            <tbody>
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted">
                                            Customer
                                        </span>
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
                                            <span class="text-muted">
                                                SI No.
                                            </span>
                                        </td>
                                        <td>
                                            {{ $booking->si_number }}
                                        </td>
                                    </tr>
                                @endif

                                @if ($booking->dr_number)
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted">
                                                DR No.
                                            </span>
                                        </td>
                                        <td>
                                            {{ $booking->dr_number }}
                                        </td>
                                    </tr>
                                @endif

                                @if ($booking->trucking)
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted">
                                                Trucking
                                            </span>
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
                                                <button type="submit" id="remove-trucking"
                                                    class="btn btn-sm btn-danger">
                                                    Remove Trucking
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endif

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted">
                                            Sales Discount Amount
                                        </span>
                                    </td>
                                    <td>
                                        @money($booking->sales_discount_amount ?? 0, 'PHP')
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted">
                                            Total Item Discount Amount
                                        </span>
                                    </td>
                                    <td>
                                        @money($booking->item_discount_amount ?? 0, 'PHP')
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted">
                                            Estimated Total Payment
                                        </span>
                                    </td>
                                    <td>
                                        @money($booking->total_payment ?? 0, 'PHP')
                                    </td>
                                </tr>

                                @if ($booking->cart)
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted">
                                                Total Payment
                                            </span>
                                        </td>
                                        <td>
                                            @money($booking->cart->total_sales ?? 0, 'PHP')
                                        </td>
                                    </tr>
                                @endif

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted">
                                            No. of Item
                                        </span>
                                    </td>
                                    <td>
                                        {{ $totalBookingItems }}
                                    </td>
                                </tr>

                                @if(env('BOOKING_APPROVAL'))
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted">
                                                Checkout Status
                                            </span>
                                        </td>
                                        <td>
                                            @switch($booking->checkout_status)
                                                @case(App\Enums\CheckoutStateType::DRAFT)
                                                    <span class="label label-light-info px-4 text-uppercase font-weight-bold label-pill label-inline mr-2">Draft</span>
                                                    @break
                                                @case(App\Enums\CheckoutStateType::UNDER_REVIEW)
                                                    <span class="label label-light-warning px-4 text-uppercase font-weight-bold label-pill label-inline mr-2">Under Review</span>
                                                    @break
                                                @case(App\Enums\CheckoutStateType::REJECTED)
                                                    <span class="label label-light-danger px-4 text-uppercase font-weight-bold label-pill label-inline mr-2">Rejected</span>
                                                    @break
                                                @case(App\Enums\CheckoutStateType::APPROVED)
                                                    <span class="label label-light-primary px-4 text-uppercase font-weight-bold label-pill label-inline mr-2">Approved</span>
                                                    @break
                                                @case(App\Enums\CheckoutStateType::COMPLETED)
                                                    <span class="label label-light-success px-4 text-uppercase font-weight-bold label-pill label-inline mr-2">Completed</span>
                                                    @break
                                            @endswitch
                                        </td>
                                    </tr>

                                    @if($booking->rejectedBy)
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">
                                                    Rejected by
                                                </span>
                                            </td>
                                            <td>
                                                {{ $booking->rejectedBy->name }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">
                                                    Rejection Reason
                                                </span>
                                            </td>
                                            <td>
                                                {{ $booking->rejection_reason }}
                                            </td>
                                        </tr>
                                    @endif

                                    @if($booking->approvedBy)
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">
                                                    Approved by
                                                </span>
                                            </td>
                                            <td>
                                                {{ $booking->approvedBy->name }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td style="width: 25%;">
                                                <span class="text-muted">
                                                    Remarks
                                                </span>
                                            </td>
                                            <td>
                                                {{ $booking->remarks }}
                                            </td>
                                        </tr>
                                    @endif
                                @endif

                                @if ($booking->delivery_date)
                                    <tr>
                                        <td style="width: 25%;">
                                            <span class="text-muted">
                                                Delivery Date
                                            </span>
                                        </td>
                                        <td>
                                            {{ date('F j, Y', strtotime($booking->delivery_date)) }}
                                        </td>
                                    </tr>
                                @endif

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted">
                                            Date Created
                                        </span>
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
</div>
