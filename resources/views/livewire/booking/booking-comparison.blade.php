<div class="col-md-12 d-flex justify-content-between align-items-start px-0">
    {{-- Booking Items --}}
    <div class="col-md-5 px-0">
        <div class="w-100 card card-custom mb-10">
            <div class="card-header flex-wrap d-flex justify-content-between">
                <div class="card-title">
                    <h3 class="card-label">
                        Booking
                    </h3>
                </div>
            </div>
            <div class="card-body p-4">
                <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                    <table
                        class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline" style="margin-top: 0 !important; margin-bottom: 0 !important">
                        <thead>
                            <tr>
                                <th class="text-left">Item</th>
                                <th class="text-right whitespace-no-wrap">Qty</th>
                                <th class="text-center">UOM</th>
                                <th class="text-center whitespace-no-wrap">Total Qty</th>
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
                                            <div class="symbol symbol-40 symbol-light-success">
                                                <div class="symbol-label text-md">
                                                    {{ getNameInitials($bookingItem->item->name) }}
                                                </div>
                                            </div>
                                        @endif
                                        <div class="ml-3">
                                            <a href="{{ route('items.show', $bookingItem->item_id) }}"
                                                class="line-height-sm d-block pb-2 text-sm" data-toggle="tooltip" 
                                                data-title="{{ $bookingItem->item->name }}">
                                                <span class="item-name">
                                                    {{ $bookingItem->item->name }}
                                                </span>
                                            </a>
                                        </div>
                                    </div>
                                </td>
    
                                <td class="text-right">
                                    @foreach($bookingItem->sizes as $size)
                                        <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                            {{ round($size->pivot->total, 3) }}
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
    <div class="col-md-5 px-0">
        <div class="card card-custom mb-10">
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
            <div class="card-body p-4">
                <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                    <table class="table table-separate table-head-custom 
                        table-checkable dataTable no-footer dtr-inline" style="margin-top: 0 !important; margin-bottom: 0 !important">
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
                                                <div class="symbol symbol-40 symbol-light-success">
                                                    <div class="symbol-label text-md">
                                                        {{ getNameInitials($bookingItem->item->name) }}
                                                    </div>
                                                </div>
                                            @endif
                                            <div class="ml-3">
                                                <a href="{{ route('items.show', $bookingItem->item_id) }}"
                                                    class="line-height-sm d-block pb-2 text-sm" data-toggle="tooltip" 
                                                    data-title="{{ $bookingItem->item->name }}">
                                                    <span class="item-name">
                                                        {{ $bookingItem->item->name }}
                                                    </span>
                                                </a>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        @if($bookingItem->cartItem)
                                            {{ $bookingItem->cartItem->quantity }}
                                        @else
                                            {{ $bookingItem->item->total_inventory }}
                                        @endif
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
                                                    {{ $bookingItem->item->total_inventory }} remaining!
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
    {{-- Cart --}}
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
