<div class="col-md-12 d-flex justify-content-between align-items-start">
    {{-- Booking Items --}}
    <div class="col-md-5">
        <div class="col-12 w-100 card card-custom mb-10">
            <div class="card-header flex-wrap d-flex justify-content-between">
                <div class="card-title">
                    <h3 class="card-label">
                        Booking
                    </h3>
                </div>
            </div>
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12 table-responsive">
                        <table
                            class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th class="text-left">Item</th>
                                    <th class="text-right">Qty</th>
                                    <th class="text-center">UOM</th>
                                    <th class="text-center">Total Qty</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($bookingItems as $bookingItem)
                                <tr>
                                    <td class="text-left">
                                        <div class="d-flex align-items-center">
                                            @if((method_exists($bookingItem->item, 'thumbnails') &&
                                            $bookingItem->item->thumbnails()->isNotEmpty()))
                                            <img src="{{ $bookingItem->item->thumbnails()->first()->thumbnail_url }}"
                                                class="img-thumbnail text-center" style="height: 50px">
                                            @else
                                            <div class="symbol symbol-50 symbol-light-success">
                                                <div class="symbol-label font-size-h5">
                                                    {{ strToUpper(substr($bookingItem->item->name, 0, 3)) }}
                                                </div>
                                            </div>
                                            @endif
                                            <div class="ml-3">
                                                <a href="{{ route('items.show', $bookingItem->item_id) }}"
                                                    class="line-height-sm d-block pb-2">
                                                    {{ $bookingItem->item->name }}
                                                    </span>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="text-right">
                                        @foreach($bookingItem->sizes as $size)
                                        <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                            {{ $size->pivot->total }}
                                        </span>
                                        @endforeach

                                        @if($bookingItem->quantity > $bookingItem->total_size_quantity)
                                        <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                            {{ $bookingItem->quantity_by_piece }}
                                        </span>
                                        @endif
                                    </td>

                                    <td class="text-center">
                                        @foreach($bookingItem->sizes as $size)
                                        <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                            {{ $size->unit_of_measurement }}
                                        </span>
                                        @endforeach

                                        @if($bookingItem->quantity > $bookingItem->total_size_quantity)
                                        <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                            {{ App\Enums\UnitOfMeasurement::PIECE() }}
                                        </span>
                                        @endif
                                    </td>

                                    <td class="text-center">
                                        {{ $bookingItem->quantity }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- Booking Items --}}

    {{-- Arrow Icon --}}
    <div class="align-self-center">
        <svg xmlns="http://www.w3.org/2000/svg" class="text-gray-400" style="width: 100%" fill="none"
            viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
        </svg>
    </div>
    {{-- Arrow Icon --}}

    {{-- Cart --}}
    <div class="col-md-5">
        <div class="col-md-12 card card-custom mb-10">
            <div class="card-header flex-wrap d-flex justify-content-between">
                <div class="card-title">
                    <h3 class="card-label">
                        @if ($booking->cart)
                            Delivered
                        @else
                            Cart
                        @endif
                    </h3>
                </div>
                <div class="card-toolbar">
                    @if($booking->cart)
                        <a href="{{ route('reports.receiptDetail', $booking->cart->id) }}" target="_blank"
                            data-toggle="tooltip" title="View Receipt" class="btn btn-primary font-weight-bolder">
                            <i class="icon-xl fas fa-receipt ml-1"></i>
                        </a>
                    @elseif($booking->bookingItems()->exists())
                        <a href="{{ route('bookings.checkout', $booking->id) }}"
                            class="btn btn-primary m-2">
                            <i class="icon-xl la la-shopping-cart"></i> Checkout
                        </a>
                    @endif
                </div>
            </div>
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12 table-responsive">
                        <table class="table table-separate table-head-custom 
                            table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th class="text-left">Item</th>

                                    @if ($booking->cart)
                                        <th class="text-center">Quantity</th>
                                    @else
                                        <th class="text-center">Available</th>
                                    @endif

                                    <th class="text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($bookingItems as $bookingItem)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if((method_exists($bookingItem->item, 'thumbnails') &&
                                            $bookingItem->item->thumbnails()->isNotEmpty()))
                                            <img src="{{ $bookingItem->item->thumbnails()->first()->thumbnail_url }}"
                                                class="img-thumbnail text-center" style="height: 50px">
                                            @else
                                            <div class="symbol symbol-50 symbol-light-success">
                                                <div class="symbol-label font-size-h5">
                                                    {{ strToUpper(substr($bookingItem->item->name, 0, 3)) }}
                                                </div>
                                            </div>
                                            @endif
                                            <div class="ml-3">
                                                <a href="{{ route('items.show', $bookingItem->item_id) }}"
                                                    class="line-height-sm d-block pb-2">
                                                    {{ $bookingItem->item->name }}
                                                    </span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span>
                                            @if($bookingItem->cartItem)
                                            {{ $bookingItem->cartItem->quantity }}
                                            @else
                                            {{ $bookingItem->item->inventories->sum('quantity') }}
                                            @endif
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        @if($bookingItem->cartItem)
                                        @if($bookingItem->quantity == $bookingItem->cartItem->quantity)
                                        <i class="fa fa-check text-success"></i>
                                        @endif
                                        @else
                                        @if($bookingItem->quantity == $bookingItem->served_quantity)
                                        <i class="fa fa-check text-success"></i>
                                        @else
                                        <span class="text-danger text-nowrap">
                                            {{ $bookingItem->item->inventories->sum('quantity') }} remaining!
                                        </span>
                                        @endif
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- Cart --}}
</div>
