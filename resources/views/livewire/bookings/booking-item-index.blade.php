<div wire:poll="refresh" class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Booking Items
            </h3>
        </div>
        <div class="card-toolbar">
            @if(auth()->user()->hasAnyRole(['Super Admin', 'Approver']) && $booking->checkout_status == App\Enums\CheckoutStateType::UNDER_REVIEW)
                <span wire:click="reject({{ $booking->id }})"
                    class="label label-danger text-uppercase label-inline font-weight-bolder cursor-pointer mr-2">
                    <i class="la la-close text-white text-sm mr-1"></i>
                    REJECT
                </span>
                <span wire:click="approve({{ $booking->id }})"
                    class="label label-primary text-uppercase label-inline font-weight-bolder cursor-pointer">
                    <i class="la la-check-double text-sm text-white mr-1"></i>
                    APPROVE
                </span>
            @endif
            @if(env('BOOKING_APPROVAL'))
                @if(($booking->checkout_status == App\Enums\CheckoutStateType::DRAFT || $booking->checkout_status == App\Enums\CheckoutStateType::REJECTED) && $bookingItems->isNotEmpty())
                    <button wire:click="submit({{ $booking->id }})" class="btn btn-sm btn-primary mr-2">
                        Submit for Review
                    </button>
                @endif
                @if ($booking->booking_module == 'Booking' && $booking->checkout_status == App\Enums\CheckoutStateType::APPROVED)
                    <div class="d-flex justify-content-end">
                        <a href="{{ route('bookings.booking', $booking->id) }}" class="btn btn-sm btn-primary">
                            Show Booking Comparison
                        </a>
                    </div>
                @endif
            @else 
                @if ($booking->booking_module == 'Booking')
                    <div class="d-flex justify-content-end">
                        <a href="{{ route('bookings.booking', $booking->id) }}" class="btn btn-sm btn-primary">
                            Show Booking Comparison
                        </a>
                    </div>
                @endif
            @endif
            @if ($booking->booking_module == 'Quotation')
                <div class="d-flex justify-content-end">
                    <a href="{{ route('bookings.quotationToBooking', $booking->id) }}" class="btn btn-sm btn-primary">
                        Convert Quotation to Booking
                    </a>
                </div>
            @endif
            @if(!$booking->cart && ($booking->checkout_status == App\Enums\CheckoutStateType::DRAFT || $booking->checkout_status == App\Enums\CheckoutStateType::REJECTED))
                <button onclick="openBookingItemModalEvent('bookings.forms.booking-item-form', {{ json_encode(['bookingId' => $booking->id]) }})" wire:loading.attr="disabled" wire:target="openBookingItemModal"
                    wire:click="openBookingItemModal" class="btn btn-sm btn-primary cursor-pointer ml-2">
                    <div class="d-flex align-items-center">
                        <span wire:loading wire:target="openBookingItemModal" class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>
                        <span wire:loading wire:target="openBookingItemModal">Opening Modal...</span>
                    </div>
                    <div wire:loading.remove wire:target="openBookingItemModal">
                        <i class="flaticon-add icon-md"></i>
                        Add Item
                    </div>
                </button>
            @endif
        </div>
    </div>
    <div class="card-body pt-3">
        <div>
            @if ($bookingItems->isNotEmpty())
                <table
                    class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                    <thead>
                        <tr>
                            <th style="width: 25%">
                                Item
                            </th>
                            <th> 
                                QTY
                            </th>
                            <th >
                                UOM
                            </th>
                            <th>
                                Price
                            </th>
                            <th>
                                Total Price
                            </th>
                            <th>
                                Discount
                            </th>
                            <th>
                                Final Price
                            </th>
                            @if($booking->checkout_status == App\Enums\CheckoutStateType::DRAFT || $booking->checkout_status == App\Enums\CheckoutStateType::REJECTED)
                                <th> </th>
                            @endif
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($bookingItems as $bookingItem)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if (method_exists($bookingItem->item, 'thumbnails') && $bookingItem->item->thumbnails()->isNotEmpty())
                                            <img src="{{ $bookingItem->item->thumbnails()->first()->thumbnail_url }}"
                                                class="img-thumbnail text-center" style="height: 50px">
                                        @else
                                            <div class="symbol symbol-50 symbol-light-success">
                                                <div class="symbol-label text-md">
                                                    {{ getNameInitials($bookingItem->item) }}
                                                </div>
                                            </div>
                                        @endif
                                        <div class="ml-3">
                                            <a href="{{ route('items.show', $bookingItem->item_id) }}"
                                                class="line-height-sm d-block">
                                                {{ $bookingItem->item }}
                                            </a>
                                            <span class="text-muted text-sm font-weight-bold">
                                                #{{ $bookingItem->id }}
                                            </span>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    @foreach ($bookingItem->sizes as $size)
                                        <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                            {{ round($size->pivot->total, 3) }}
                                        </span>
                                    @endforeach

                                    @if ($bookingItem->quantity_by_piece)
                                        <span
                                            class="text-dark-75 line-height-sm d-block pt-3 pb-3 align-self-center">
                                            {{ round($bookingItem->quantity_by_piece, 3) }}
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @foreach ($bookingItem->sizes as $size)
                                        <a href="{{ route('sizes.show', $size->id) }}"
                                            class="line-height-sm d-block pt-3 pb-3">
                                            {{ $size->unit_of_measurement }}
                                        </a>
                                    @endforeach

                                    @if ($bookingItem->quantity_by_piece)
                                        <span class="line-height-sm d-block pt-3 pb-3">
                                            {{ App\Enums\UnitOfMeasurement::PIECE() }}
                                        </span>
                                    @endif
                                </td>

                                <td style="width: 15%">
                                    @foreach ($bookingItem->sizes as $size)
                                        <span
                                            class="text-dark-75 line-height-sm d-block pt-3 pb-3 flex-column">
                                            @if ($bookingItem->price_markup_amount)
                                                @money($bookingItem->price_with_tax * $size->quantity ?? 0, 'PHP')
                                                + @money($bookingItem->price_markup_amount * $size->quantity ?? 0, 'PHP')
                                                ({{ $bookingItem->price_markup_percentage }}{{ $bookingItem->is_markup_percentage ? '%' : null }})
                                                = @money($bookingItem->taxed_price_with_markup * $size->quantity ?? 0, 'PHP')
                                            @else
                                                @money($bookingItem->price_with_tax * $size->quantity ?? 0, 'PHP')
                                            @endif
                                        </span>
                                    @endforeach

                                    @if ($bookingItem->quantity_by_piece)
                                        <span
                                            class="text-dark-75 line-height-sm d-block pt-3 pb-3 flex-column">
                                            @if ($bookingItem->price_markup_amount)
                                                @money($bookingItem->price_with_tax ?? 0, 'PHP')
                                                + @money($bookingItem->price_markup_amount ?? 0, 'PHP')
                                                ({{ $bookingItem->price_markup_percentage }}{{ $bookingItem->is_markup_percentage ? '%' : null }})
                                                = @money($bookingItem->taxed_price_with_markup ?? 0, 'PHP')
                                            @else
                                                @money($bookingItem->price_with_tax ?? 0, 'PHP')
                                            @endif
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @foreach ($bookingItem->sizes as $size)
                                        <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                            @money($bookingItem->taxed_price_with_markup * $size->total_quantity ?? 0, 'PHP')
                                        </span>
                                    @endforeach

                                    @if ($bookingItem->quantity > $bookingItem->total_size_quantity)
                                        <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                            @money($bookingItem->taxed_price_with_markup * $bookingItem->quantity_by_piece ?? 0, 'PHP')
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @foreach ($bookingItem->sizes as $size)
                                        <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                            @if ($bookingItem->is_discount_percentage)
                                                {{ floatval($bookingItem->discount) }}%
                                            @else
                                                @money($bookingItem->discount * $size->total_quantity ?? 0, 'PHP')
                                            @endif
                                        </span>
                                    @endforeach

                                    @if ($bookingItem->quantity_by_piece)
                                        <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                            @if ($bookingItem->is_discount_percentage)
                                                {{ floatval($bookingItem->discount) }}%
                                            @else
                                                @money($bookingItem->discount * $bookingItem->quantity_by_piece ?? 0, 'PHP')
                                            @endif
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @foreach ($bookingItem->sizes as $size)
                                        <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                            @money($bookingItem->final_price * $size->total_quantity ?? 0, 'PHP')
                                        </span>
                                    @endforeach

                                    @if ($bookingItem->quantity_by_piece)
                                        <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                            @money($bookingItem->final_price * $bookingItem->quantity_by_piece ?? 0, 'PHP')
                                        </span>
                                    @endif
                                </td>

                                @if($booking->checkout_status == App\Enums\CheckoutStateType::DRAFT || $booking->checkout_status == App\Enums\CheckoutStateType::REJECTED)
                                    <td class="text-right">
                                        @if (!$bookingItem->cartItem)
                                            <div class="d-flex justify-content-end align-items-center">
                                                <button onclick="openBookingItemModalEvent('bookings.forms.booking-item-form', {{ json_encode(['bookingId' => $booking->id, 'bookingItemId' => $bookingItem->id]) }})" 
                                                    wire:click="openEditBookingItemModal({{ $bookingItem->id }})"
                                                    wire:target="openEditBookingItemModal({{ $bookingItem->id }})"
                                                    class="btn btn-icon btn-light btn-hover-primary btn-sm mx-1" title="Update booking item" data-toggle="tooltip">
                                                    <span wire:loading.remove wire:target="openEditBookingItemModal({{ $bookingItem->id }})" class="svg-icon svg-icon-primary svg-icon-sm"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Write.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                            <rect x="0" y="0" width="24" height="24"/>
                                                            <path d="M12.2674799,18.2323597 L12.0084872,5.45852451 C12.0004303,5.06114792 12.1504154,4.6768183 12.4255037,4.38993949 L15.0030167,1.70195304 L17.5910752,4.40093695 C17.8599071,4.6812911 18.0095067,5.05499603 18.0083938,5.44341307 L17.9718262,18.2062508 C17.9694575,19.0329966 17.2985816,19.701953 16.4718324,19.701953 L13.7671717,19.701953 C12.9505952,19.701953 12.2840328,19.0487684 12.2674799,18.2323597 Z" fill="#000000" fill-rule="nonzero" transform="translate(14.701953, 10.701953) rotate(-135.000000) translate(-14.701953, -10.701953) "/>
                                                            <path d="M12.9,2 C13.4522847,2 13.9,2.44771525 13.9,3 C13.9,3.55228475 13.4522847,4 12.9,4 L6,4 C4.8954305,4 4,4.8954305 4,6 L4,18 C4,19.1045695 4.8954305,20 6,20 L18,20 C19.1045695,20 20,19.1045695 20,18 L20,13 C20,12.4477153 20.4477153,12 21,12 C21.5522847,12 22,12.4477153 22,13 L22,18 C22,20.209139 20.209139,22 18,22 L6,22 C3.790861,22 2,20.209139 2,18 L2,6 C2,3.790861 3.790861,2 6,2 L12.9,2 Z" fill="#000000" fill-rule="nonzero" opacity="0.3"/>
                                                        </g>
                                                    </svg><!--end::Svg Icon--></span>
                                                    <span wire:loading wire:target="openEditBookingItemModal({{ $bookingItem->id }})" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                                </button>
                                                <button wire:click="delete({{ $bookingItem->id }})" wire:target="delete({{ $bookingItem->id }})"
                                                    class="btn btn-icon btn-light btn-hover-danger btn-sm mx-1" title="Delete booking item" data-toggle="tooltip">
                                                    <span wire:loading.remove wire:target="delete({{ $bookingItem->id }})" class="svg-icon svg-icon-danger svg-icon-sm"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Communication\Write.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                                                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                                            <rect x="0" y="0" width="24" height="24"/>
                                                            <path d="M6,8 L6,20.5 C6,21.3284271 6.67157288,22 7.5,22 L16.5,22 C17.3284271,22 18,21.3284271 18,20.5 L18,8 L6,8 Z" fill="#000000" fill-rule="nonzero"/>
                                                            <path d="M14,4.5 L14,4 C14,3.44771525 13.5522847,3 13,3 L11,3 C10.4477153,3 10,3.44771525 10,4 L10,4.5 L5.5,4.5 C5.22385763,4.5 5,4.72385763 5,5 L5,5.5 C5,5.77614237 5.22385763,6 5.5,6 L18.5,6 C18.7761424,6 19,5.77614237 19,5.5 L19,5 C19,4.72385763 18.7761424,4.5 18.5,4.5 L14,4.5 Z" fill="#000000" opacity="0.3"/>
                                                        </g>
                                                    </svg><!--end::Svg Icon--></span>
                                                    <span wire:loading wire:target="delete({{ $bookingItem->id }})" class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                                </button>
                                            </div>
                                        @endif
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="d-flex justify-content-center">
                    {{ $bookingItems->links() }}
                </div>
            @else
                <div class="w-100 d-flex justify-content-center">
                    <div class="d-flex flex-col align-items-center">
                        <span class="svg-icon svg-icon-primary svg-icon-8x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Files\Deleted-folder.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                <rect x="0" y="0" width="24" height="24"/>
                                <path d="M3.5,21 L20.5,21 C21.3284271,21 22,20.3284271 22,19.5 L22,8.5 C22,7.67157288 21.3284271,7 20.5,7 L10,7 L7.43933983,4.43933983 C7.15803526,4.15803526 6.77650439,4 6.37867966,4 L3.5,4 C2.67157288,4 2,4.67157288 2,5.5 L2,19.5 C2,20.3284271 2.67157288,21 3.5,21 Z" fill="#000000" opacity="0.3"/>
                                <path d="M10.5857864,14 L9.17157288,12.5857864 C8.78104858,12.1952621 8.78104858,11.5620972 9.17157288,11.1715729 C9.56209717,10.7810486 10.1952621,10.7810486 10.5857864,11.1715729 L12,12.5857864 L13.4142136,11.1715729 C13.8047379,10.7810486 14.4379028,10.7810486 14.8284271,11.1715729 C15.2189514,11.5620972 15.2189514,12.1952621 14.8284271,12.5857864 L13.4142136,14 L14.8284271,15.4142136 C15.2189514,15.8047379 15.2189514,16.4379028 14.8284271,16.8284271 C14.4379028,17.2189514 13.8047379,17.2189514 13.4142136,16.8284271 L12,15.4142136 L10.5857864,16.8284271 C10.1952621,17.2189514 9.56209717,17.2189514 9.17157288,16.8284271 C8.78104858,16.4379028 8.78104858,15.8047379 9.17157288,15.4142136 L10.5857864,14 Z" fill="#000000"/>
                            </g>
                        </svg><!--end::Svg Icon--></span>
                        <span class="text-lg text-dark mt-5">There are currently no booking items.</span>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

@push('scripts')
    <script>
        function openBookingItemModalEvent(modalName, jsonData) {
            Livewire.emit('openModal', modalName, jsonData);
        }
    </script>
@endpush
