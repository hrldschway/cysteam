<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Item
            </h3>
        </div>
        <div class="card-toolbar">
            @if (!$booking->cart)
                <a href="{{ route('bookingItems.create', $booking->id) }}" class="btn btn-primary d-flex">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    Add Item
                </a>
            @endif
        </div>
    </div>
    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12">
                    @if ($bookingItems->isNotEmpty())
                        <table
                            class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>Quantity</th>
                                    <th>UOM</th>
                                    <th class="text-center">Price</th>
                                    <th class="text-center">Total Price</th>
                                    <th class="text-center">Discount</th>
                                    <th class="text-center">Disc Total Price</th>
                                    <th></th>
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
                                                        <div class="symbol-label font-size-h5">
                                                            {{ strToUpper(substr($bookingItem->item->name, 0, 3)) }}
                                                        </div>
                                                    </div>
                                                @endif
                                                <div class="ml-3">
                                                    <a href="{{ route('items.show', $bookingItem->item->id) }}"
                                                        class="line-height-sm d-block pb-2">
                                                        {{ $bookingItem->item->name }}
                                                    </a>
                                                    <span class="text-muted font-weight-bold"> #{{ $bookingItem->id }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="text-center">
                                            @foreach ($bookingItem->sizes as $size)
                                                <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                    {{ round($size->pivot->total, 3) }}
                                                </span>
                                            @endforeach

                                            @if ($bookingItem->quantity_by_piece)
                                                <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                    {{ round($bookingItem->quantity_by_piece, 3) }}
                                                </span>
                                            @endif
                                        </td>

                                        <td class="text-center">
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

                                        <td class="text-center">
                                            @foreach ($bookingItem->sizes as $size)
                                                <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                    @if ($bookingItem->price_markup_amount)
                                                        <div>
                                                            @money($bookingItem->price_with_tax * $size->quantity ?? 0, 'PHP')
                                                            + @money($bookingItem->price_markup_amount * $size->quantity ?? 0, 'PHP')
                                                            ({{ $bookingItem->price_markup_percentage }}{{ $bookingItem->is_markup_percentage ? '%' : null }})
                                                        </div>
                                                        <div class="mt-2">
                                                            = @money($bookingItem->taxed_price_with_markup * $size->quantity ?? 0, 'PHP')
                                                        </div>
                                                    @else
                                                        @money($bookingItem->price_with_tax * $size->quantity ?? 0, 'PHP')
                                                    @endif
                                                </span>
                                            @endforeach

                                            @if ($bookingItem->quantity_by_piece)
                                                <span class="text-dark-75 line-height-sm d-block pt-3 pb-3 flex-column">
                                                    @if ($bookingItem->price_markup_amount)
                                                        <div>
                                                            @money($bookingItem->price_with_tax ?? 0, 'PHP')
                                                            + @money($bookingItem->price_markup_amount ?? 0, 'PHP')
                                                                ({{ $bookingItem->price_markup_percentage }}{{ $bookingItem->is_markup_percentage ? '%' : null }})
                                                        </div>
                                                        <div class="mt-2">
                                                            = @money($bookingItem->taxed_price_with_markup * $bookingItem->quantity_by_piece ?? 0, 'PHP')
                                                        </div>
                                                    @else
                                                        @money($bookingItem->price_with_tax * $bookingItem->quantity_by_piece ?? 0, 'PHP')
                                                    @endif
                                                </span>
                                            @endif
                                        </td>

                                        <td class="text-center">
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

                                        <td class="text-center">
                                            @foreach ($bookingItem->sizes as $size)
                                                <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                    @if($bookingItem->booking->customer->pricing)
                                                        @if ($bookingItem->is_discount_percentage)
                                                            {{ $bookingItem->discount }}
                                                        @else
                                                            @money($bookingItem->discount * $size->total_quantity ?? 0, 'PHP')
                                                        @endif
                                                    @else
                                                        @if ($bookingItem->is_percentage)
                                                            {{ floatVal($bookingItem->discount_value) }}%
                                                        @else
                                                            @money($bookingItem->discount_value * $size->total_quantity ?? 0, 'PHP')
                                                        @endif
                                                    @endif
                                                </span>
                                            @endforeach

                                            @if ($bookingItem->quantity_by_piece)
                                                <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                    @if($bookingItem->booking->customer->pricing)
                                                        @if ($bookingItem->is_discount_percentage)
                                                            {{ $bookingItem->discount }}
                                                        @else
                                                            @money($bookingItem->discount * $bookingItem->quantity_by_piece ?? 0, 'PHP')
                                                        @endif
                                                    @else
                                                        @if ($bookingItem->is_percentage)
                                                            {{ floatVal($bookingItem->discount_value) }}%
                                                        @else
                                                            @money($bookingItem->discount_value * $bookingItem->quantity_by_piece ?? 0, 'PHP')
                                                        @endif
                                                    @endif
                                                </span>
                                            @endif
                                        </td>

                                        <td class="text-center">
                                            @foreach ($bookingItem->sizes as $size)
                                                <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                    @if ($bookingItem->booking->customer->pricing)
                                                        @money((($bookingItem->taxed_price_with_markup * (100 - $bookingItem->discount_rate)) / 100) * $size->total_quantity ?? 0, 'PHP')
                                                    @else
                                                        @if ($bookingItem->is_percentage)
                                                            @money((($bookingItem->taxed_price_with_markup * (100 - $bookingItem->discount_value)) / 100) * $size->total_quantity ?? 0, 'PHP')
                                                        @else
                                                            @money(($bookingItem->taxed_price_with_markup - $bookingItem->discount_amount) * $size->total_quantity ?? 0, 'PHP')
                                                        @endif
                                                    @endif
                                                </span>
                                            @endforeach

                                            @if ($bookingItem->quantity > $bookingItem->total_size_quantity)
                                                <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                    @if ($bookingItem->booking->customer->pricing)
                                                        @money((($bookingItem->taxed_price_with_markup * (100 - $bookingItem->discount_rate)) / 100) * $bookingItem->quantity_by_piece ?? 0, 'PHP')
                                                    @else
                                                        @if($bookingItem->is_percentage)
                                                            @money((($bookingItem->taxed_price_with_markup * (100 - $bookingItem->discount_value)) / 100) * $bookingItem->quantity_by_piece ?? 0, 'PHP')
                                                        @else
                                                            @money(($bookingItem->taxed_price_with_markup - $bookingItem->discount_amount) * $bookingItem->quantity_by_piece ?? 0, 'PHP')
                                                        @endif
                                                    @endif
                                                </span>
                                            @endif
                                        </td>

                                        <td class="text-right">
                                            <div class="d-inline-flex">
                                                @if (!$bookingItem->cartItem)
                                                    <a href="{{ route('bookingItems.edit', [$booking->id, $bookingItem->id]) }}"
                                                        class="btn btn-sm btn-clean btn-icon">
                                                        <i class="la la-edit"></i>
                                                    </a>

                                                    <form class="d-inline"
                                                        action="{{ route('bookingItems.destroy', [$booking->id, $bookingItem->id]) }}"
                                                        method="post">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button class="btn btn-sm btn-clean btn-icon" type="submit">
                                                            <i class="la la-trash"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="d-flex justify-content-center">
                            {{ $bookingItems->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
