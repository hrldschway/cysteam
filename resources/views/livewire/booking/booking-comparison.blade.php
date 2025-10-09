<div class="col-md-12 px-0">
    <div class="card card-custom mb-10">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div class="card-title">
                <h3 class="card-label">Convert Booking to Cart</h3>
            </div>
            <div class="card-toolbar">
                @if($booking->cart)
                    <a href="{{ route('reports.receiptDetail', $booking->cart->id) }}" target="_blank"
                        data-toggle="tooltip" title="View Receipt" class="btn btn-sm btn-primary d-flex align-items-center">
                        <i class="icon-md fas fa-receipt ml-1"></i>
                    </a>
                @elseif($booking->bookingItems()->exists())
                    <a href="{{ route('bookings.checkout', $booking->id) }}"
                        class="btn btn-sm btn-primary d-flex align-items-center">
                        <i class="icon-md la la-shopping-cart"></i> Checkout
                    </a>
                @endif
            </div>
        </div>

        <div class="card-body">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline" style="margin-top: 0 !important; margin-bottom: 0 !important">
                    <thead>
                        <tr>
                            <th class="text-left" style="width: 200px; !important">Item</th>
                            <th class="text-right whitespace-no-wrap">Requested Qty</th>
                            <th class="text-right">UOM</th>
                            <th class="text-right">Price</th>
                            <th class="text-right whitespace-no-wrap">Total Qty</th>
                            @if ($booking->cart)
                                <th class="text-right whitespace-no-wrap">Served Quantity</th>
                            @else
                                <th class="text-right">Available</th>
                                <th class="text-right whitespace-no-wrap">Confirmed qty</th>
                            @endif
                            <th class="text-right" style="width: 100px !important;">Status</th>
                            <th class="text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($bookingItems as $bookingItem)
                            <tr>
                                <td>
                                    {{-- ITEM --}}
                                    <div class="d-flex align-items-center">
                                        @if((method_exists($bookingItem->item, 'thumbnails') && $bookingItem->item->thumbnails()->isNotEmpty()))
                                            <img src="{{ $bookingItem->item->thumbnails()->first()->thumbnail_url }}" class="img-thumbnail text-center" style="height: 50px">
                                        @else
                                            <div class="symbol symbol-40 symbol-light-success">
                                                <div class="symbol-label text-md">
                                                    {{ getNameInitials($bookingItem->item->name) }}
                                                </div>
                                            </div>
                                        @endif
                                        <div class="ml-3">
                                            <a href="{{ route('items.show', $bookingItem->item_id) }}" class="line-height-md d-block pb-2 text-md" data-toggle="tooltip" data-title="{{ $bookingItem->item->name }}">
                                                <span class="item-name">{{ $bookingItem->item->name }}</span>
                                            </a>
                                        </div>
                                    </div>
                                </td>

                                <td class="text-right">
                                    {{-- Quantity --}}
                                    @foreach($bookingItem->sizes as $size)
                                        <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                            {{ round($size->pivot->total, 3) }}
                                        </span>
                                    @endforeach
                                    @if($bookingItem->quantity > $bookingItem->total_size_quantity)
                                        <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                            {{ formattedNumber($bookingItem->quantity_by_piece, 3) }}
                                        </span>
                                    @endif
                                </td>

                                <td class="text-right">
                                    {{-- UOM --}}
                                    @foreach($bookingItem->sizes as $size)
                                        <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">{{ $size->unit_of_measurement }}</span>
                                    @endforeach
                                    @if($bookingItem->quantity > $bookingItem->total_size_quantity)
                                        <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">{{ App\Enums\UnitOfMeasurement::PIECE() }}</span>
                                    @endif
                                </td>

                                <td class="text-right">
                                    {{-- Price --}}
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

                                <td class="text-right">
                                    {{-- Total Quantity --}}
                                    {{ formattedNumber($bookingItem->quantity, 3) }}
                                </td>

                                <td class="text-right">
                                    @if($bookingItem->cartItem)
                                        {{-- Served Quantity --}}
                                        {{ formattedNumber($bookingItem->cartItem->quantity, 3) }}
                                    @else
                                        {{-- Available --}}
                                        {{ formattedNumber($bookingItem->item->total_inventory, 3) }}
                                    @endif
                                </td>

                                @if(!$booking->cart)
                                    <td class="text-right">
                                        {{-- To be served qty: how much more needs to be served from booking considering what's already in cart, capped by available inventory --}}
                                        {{ $this->getToBeServedQuantity($bookingItem) }}
                                    </td>
                                @endif

                                <td class="text-right">
                                    {!! $this->getStatusBadge($bookingItem) !!}
                                </td>

                                <td class="text-right">
                                    {{ $this->getTheTotalPrice($bookingItem) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="d-flex justify-content-end mt-4">
                    <div class="text-right">
                        <div class="font-weight-bold">Grand Total</div>
                        <div class="h4 text-primary">{{ $this->getTheGrandTotal($bookingItems) }}</div>
                    </div>
                </div>
                @if(method_exists($bookingItems, 'links'))
                    <div class="d-flex justify-content-center">
                        {{ $bookingItems->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
    .item-name {
        overflow: hidden;
        text-overflow: ellipsis;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
    }
</style>
