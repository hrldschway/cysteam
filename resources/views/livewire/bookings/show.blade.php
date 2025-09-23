<div wire:poll="refresh">
    <div class="card card-custom gutter-b">
        <div class="card-body">
            <!-- Profile Card Layout -->
            <div class="row mb-6">
                <div class="col-12">
                    <div class="bg-light-primary rounded-lg p-6 mb-4">
                        <div class="d-flex align-items-center">
                            <!-- Customer Avatar -->
                            <div class="symbol symbol-60 symbol-circle mr-5 flex-shrink-0">
                                <div class="symbol-label bg-primary">
                                    <span class="font-size-h4 font-weight-boldest text-white">
                                        {{ strtoupper(substr(object_get($booking->customer, 'name', 'C'), 0, 1)) }}
                                    </span>
                                </div>
                            </div>
                            
                            <!-- Customer Info -->
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <h4 class="font-weight-bolder text-dark mb-1">
                                            <a href="{{ route('customers.show', $booking->customer_id) }}" class="text-primary text-hover-primary">
                                                {{ object_get($booking->customer, 'name', 'N/A') }}
                                            </a>
                                        </h4>
                                        <div class="text-muted font-size-sm">
                                            <i class="flaticon2-user mr-1"></i>Customer ID: #{{ $booking->customer_id }}
                                            @if($booking->salesperson)
                                                <span class="mx-2">•</span>
                                                <i class="flaticon2-user-1 mr-1"></i>Sales: {{ object_get($booking->salesperson->user, 'name', 'N/A') }}
                                            @endif
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-muted font-size-sm">Booking ID</div>
                                        <div class="font-weight-boldest font-size-lg text-primary">#{{ $booking->id }}</div>
                                    </div>
                                </div>
                                
                                <!-- Tags -->
                                <div class="d-flex flex-wrap align-items-center">
                                    @if($booking->booking_module)
                                        <span class="label label-light-info label-inline mr-2 mb-1">
                                            {{ $booking->booking_module }}
                                        </span>
                                    @endif
                                    @switch($booking->vat_type)
                                        @case('vat_sale')
                                            <span class="label label-success label-inline mr-2 mb-1">
                                                {{ ucwords(str_replace('_', ' ', $booking->vat_type)) }}
                                            </span>
                                            @break
                                        @case('zero_rated')
                                            <span class="label label-info label-inline mr-2 mb-1">
                                                {{ ucwords(str_replace('_', ' ', $booking->vat_type)) }}
                                            </span>
                                            @break
                                        @case('vat_exempt')
                                            <span class="label label-warning label-inline mr-2 mb-1 text-dark">
                                                {{ ucwords(str_replace('_', ' ', $booking->vat_type)) }}
                                            </span>
                                            @break
                                    @endswitch
                                    @if(env('BOOKING_APPROVAL'))
                                        @switch($booking->checkout_status)
                                            @case(App\Enums\CheckoutStateType::DRAFT)
                                                <span class="label label-light-info label-inline mr-2 mb-1">Draft</span>
                                                @break
                                            @case(App\Enums\CheckoutStateType::UNDER_REVIEW)
                                                <span class="label label-light-warning label-inline mr-2 mb-1">Under Review</span>
                                                @break
                                            @case(App\Enums\CheckoutStateType::REJECTED)
                                                <span class="label label-light-danger label-inline mr-2 mb-1">Rejected</span>
                                                @break
                                            @case(App\Enums\CheckoutStateType::APPROVED)
                                                <span class="label label-light-primary label-inline mr-2 mb-1">Approved</span>
                                                @break
                                            @case(App\Enums\CheckoutStateType::COMPLETED)
                                                <span class="label label-light-success label-inline mr-2 mb-1">Completed</span>
                                                @break
                                        @endswitch
                                    @endif
                                    <div class="ml-auto">
                                        <span class="text-muted font-size-sm">{{ $totalBookingItems }} items</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Compact Information Grid -->
            <div class="row mb-6">
                <!-- Financial Information -->
                <div class="col-lg-4 col-md-6">
                    <div class="d-flex align-items-center mb-4">
                        <div class="symbol symbol-40 symbol-circle symbol-light-success mr-3">
                            <span class="symbol-label">
                                <i class="flaticon2-analytics-2 font-size-lg text-success"></i>
                            </span>
                        </div>
                        <div class="flex-grow-1">
                            <div class="text-muted font-size-sm">Estimated Total</div>
                            <div class="font-weight-boldest text-dark font-size-lg">@money($booking->total_payment ?? 0, 'PHP')</div>
                        </div>
                    </div>
                </div>

                @if ($booking->cart)
                <div class="col-lg-4 col-md-6">
                    <div class="d-flex align-items-center mb-4">
                        <div class="symbol symbol-40 symbol-circle symbol-light-primary mr-3">
                            <span class="symbol-label">
                                <i class="flaticon2-check font-size-lg text-primary"></i>
                            </span>
                        </div>
                        <div class="flex-grow-1">
                            <div class="text-muted font-size-sm">Actual Total</div>
                            <div class="font-weight-boldest text-primary font-size-lg">@money($booking->cart->total_sales ?? 0, 'PHP')</div>
                        </div>
                    </div>
                </div>
                @endif

                <div class="col-lg-4 col-md-6">
                    <div class="d-flex align-items-center mb-4">
                        <div class="symbol symbol-40 symbol-circle symbol-light-info mr-3">
                            <span class="symbol-label">
                                <i class="flaticon2-time font-size-lg text-info"></i>
                            </span>
                        </div>
                        <div class="flex-grow-1">
                            <div class="text-muted font-size-sm">Created</div>
                            <div class="font-weight-bolder text-dark">{{ Carbon\Carbon::parse($booking->created_at)->format('M j, Y') }}</div>
                        </div>
                    </div>
                </div>

                @if ($booking->si_number)
                <div class="col-lg-4 col-md-6">
                    <div class="d-flex align-items-center mb-4">
                        <div class="symbol symbol-40 symbol-circle symbol-light-warning mr-3">
                            <span class="symbol-label">
                                <i class="flaticon2-file font-size-lg text-warning"></i>
                            </span>
                        </div>
                        <div class="flex-grow-1">
                            <div class="text-muted font-size-sm">SI Number</div>
                            <div class="font-weight-bolder text-dark">{{ $booking->si_number }}</div>
                        </div>
                    </div>
                </div>
                @endif

                @if ($booking->dr_number)
                <div class="col-lg-4 col-md-6">
                    <div class="d-flex align-items-center mb-4">
                        <div class="symbol symbol-40 symbol-circle symbol-light-danger mr-3">
                            <span class="symbol-label">
                                <i class="flaticon2-document font-size-lg text-danger"></i>
                            </span>
                        </div>
                        <div class="flex-grow-1">
                            <div class="text-muted font-size-sm">DR Number</div>
                            <div class="font-weight-bolder text-dark">{{ $booking->dr_number }}</div>
                        </div>
                    </div>
                </div>
                @endif

                @if ($booking->delivery_date)
                <div class="col-lg-4 col-md-6">
                    <div class="d-flex align-items-center mb-4">
                        <div class="symbol symbol-40 symbol-circle symbol-light-success mr-3">
                            <span class="symbol-label">
                                <i class="flaticon2-calendar-3 font-size-lg text-success"></i>
                            </span>
                        </div>
                        <div class="flex-grow-1">
                            <div class="text-muted font-size-sm">Delivery Date</div>
                            <div class="font-weight-bolder text-dark">{{ date('M j, Y', strtotime($booking->delivery_date)) }}</div>
                        </div>
                    </div>
                </div>
                @endif

                <div class="col-lg-4 col-md-6">
                    <div class="d-flex align-items-center mb-4">
                        <div class="symbol symbol-40 symbol-circle symbol-light-info mr-3">
                            <span class="symbol-label">
                                <i class="flaticon2-percentage font-size-lg text-info"></i>
                            </span>
                        </div>
                        <div class="flex-grow-1">
                            <div class="text-muted font-size-sm">Sales Discount</div>
                            <div class="font-weight-bolder text-dark">@money($booking->sales_discount_amount ?? 0, 'PHP')</div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="d-flex align-items-center mb-4">
                        <div class="symbol symbol-40 symbol-circle symbol-light-warning mr-3">
                            <span class="symbol-label">
                                <i class="flaticon2-tag font-size-lg text-warning"></i>
                            </span>
                        </div>
                        <div class="flex-grow-1">
                            <div class="text-muted font-size-sm">Item Discount</div>
                            <div class="font-weight-bolder text-dark">@money($booking->item_discount_amount ?? 0, 'PHP')</div>
                        </div>
                    </div>
                </div>

                @if ($booking->trucking)
                <div class="col-12">
                    <div class="bg-light-success rounded p-4 mb-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <div class="symbol symbol-40 symbol-circle symbol-success mr-3">
                                    <span class="symbol-label">
                                        <i class="flaticon2-delivery-truck font-size-lg text-white"></i>
                                    </span>
                                </div>
                                <div>
                                    <div class="text-muted font-size-sm">Trucking Company</div>
                                    <div class="font-weight-bolder text-dark font-size-lg">
                                        <a href="{{ route('truckings.show', $booking->trucking_id) }}" class="text-success text-hover-primary">
                                            {{ object_get($booking->trucking, 'name', 'N/A') }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <form action="{{ route('bookings.removeTrucking', $booking->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="btn btn-light-danger btn-sm font-weight-bolder">
                                    <i class="flaticon2-cross mr-1"></i>Remove
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endif
            </div>

            <!-- Footer with Approval Info and Action Buttons -->
            <div class="row">
                <div class="col-12">
                    <div class="d-flex justify-content-between align-items-center pt-4 border-top">
                        <!-- Approval Information (Left Side) -->
                        <div class="d-flex align-items-center">
                            @if(env('BOOKING_APPROVAL'))
                                @if($booking->rejectedBy)
                                    <div class="d-flex align-items-center">
                                        <div class="symbol symbol-30 symbol-circle symbol-light-danger mr-3">
                                            <span class="symbol-label">
                                                <i class="flaticon-warning font-size-sm text-danger"></i>
                                            </span>
                                        </div>
                                        <div>
                                            <div class="font-weight-bolder text-danger font-size-sm mb-0">Rejected by: {{ $booking->rejectedBy->name }}</div>
                                            @if($booking->rejection_reason)
                                                <div class="text-muted font-size-xs">{{ $booking->rejection_reason }}</div>
                                            @endif
                                        </div>
                                    </div>
                                @elseif($booking->approvedBy)
                                    <div class="d-flex align-items-center">
                                        <div class="symbol symbol-30 symbol-circle symbol-light-success mr-3">
                                            <span class="symbol-label">
                                                <i class="la la-check text-success"></i>
                                            </span>
                                        </div>
                                        <div>
                                            <div class="font-weight-bolder text-success font-size-sm mb-0">Approved by: {{ $booking->approvedBy->name }}</div>
                                            @if($booking->remarks)
                                                <div class="text-muted font-size-xs">{{ $booking->remarks }}</div>
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            @endif
                        </div>

                        <!-- Action Buttons (Right Side) -->
                        <div class="d-flex align-items-center">
                        @if($booking->bookingItems->count() > 0)
                            @if ($booking->booking_module == 'Quotation')
                                <a href="{{ route('bookings.print', $booking->id) }}" target="_blank" class="btn btn-sm btn-primary mr-2">
                                    <i class="icon-md la la-receipt"></i>
                                    Print Quotation
                                </a>
                            @else
                                <a href="{{ route('bookings.print', $booking->id) }}" target="_blank" class="btn btn-sm btn-primary mr-2">
                                    Print Booking Report
                                </a>
                            @endif
                        @endif
                        @if ($booking->cart()->exists())
                            <a href="{{ route('bookings.bookingCartComparison', $booking->id) }}" class="btn btn-sm btn-primary mr-2">
                                Booking-Cart Comparison
                            </a>
                        @endif
                        @if ($booking->cart)
                            <a wire:click="checkIfHasCartReceipt()"
                                class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1" title="View Receipt" data-toggle="tooltip">
                                <i class="fas fa-receipt text-md text-primary"></i>
                            </a>
                        @else
                            <a wire:click="$emit('openModal', 'bookings.forms.create', {{ json_encode(['bookingModule' => $booking->booking_module, 'bookingId' => $booking->id]) }})"
                                class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1 cursor-pointer" title="Update booking" data-toggle="tooltip">
                                <span class="svg-icon svg-icon-primary svg-icon-sm"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Write.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                        <rect x="0" y="0" width="24" height="24"/>
                                        <path d="M12.2674799,18.2323597 L12.0084872,5.45852451 C12.0004303,5.06114792 12.1504154,4.6768183 12.4255037,4.38993949 L15.0030167,1.70195304 L17.5910752,4.40093695 C17.8599071,4.6812911 18.0095067,5.05499603 18.0083938,5.44341307 L17.9718262,18.2062508 C17.9694575,19.0329966 17.2985816,19.701953 16.4718324,19.701953 L13.7671717,19.701953 C12.9505952,19.701953 12.2840328,19.0487684 12.2674799,18.2323597 Z" fill="#000000" fill-rule="nonzero" transform="translate(14.701953, 10.701953) rotate(-135.000000) translate(-14.701953, -10.701953) "/>
                                        <path d="M12.9,2 C13.4522847,2 13.9,2.44771525 13.9,3 C13.9,3.55228475 13.4522847,4 12.9,4 L6,4 C4.8954305,4 4,4.8954305 4,6 L4,18 C4,19.1045695 4.8954305,20 6,20 L18,20 C19.1045695,20 20,19.1045695 20,18 L20,13 C20,12.4477153 20.4477153,12 21,12 C21.5522847,12 22,12.4477153 22,13 L22,18 C22,20.209139 20.209139,22 18,22 L6,22 C3.790861,22 2,20.209139 2,18 L2,6 C2,3.790861 3.790861,2 6,2 L12.9,2 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                    </g>
                                </svg><!--end::Svg Icon--></span>
                            </a>
                            <button wire:click="delete({{ $booking->id }})" wire:target="delete({{ $booking->id }})"
                                class="btn btn-icon btn-light btn-hover-danger btn-sm mx-1" title="Delete booking" data-toggle="tooltip">
                                <span wire:loading.remove wire:target="delete({{ $booking->id }})" class="svg-icon svg-icon-danger svg-icon-sm"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Write.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                        <rect x="0" y="0" width="24" height="24"/>
                                        <path d="M6,8 L6,20.5 C6,21.3284271 6.67157288,22 7.5,22 L16.5,22 C17.3284271,22 18,21.3284271 18,20.5 L18,8 L6,8 Z" fill="#000000" fill-rule="nonzero"/>
                                        <path d="M14,4.5 L14,4 C14,3.44771525 13.5522847,3 13,3 L11,3 C10.4477153,3 10,3.44771525 10,4 L10,4.5 L5.5,4.5 C5.22385763,4.5 5,4.72385763 5,5 L5,5.5 C5,5.77614237 5.22385763,6 5.5,6 L18.5,6 C18.7761424,6 19,5.77614237 19,5.5 L19,5 C19,4.72385763 18.7761424,4.5 18.5,4.5 L14,4.5 Z" fill="#000000" opacity="0.3"/>
                                    </g>
                                </svg><!--end::Svg Icon--></span>
                                <span wire:loading wire:target="delete({{ $booking->id }})" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                            </button>
                        @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Old table structure as fallback (hidden) -->
            <div class="d-none">
                <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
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

                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
