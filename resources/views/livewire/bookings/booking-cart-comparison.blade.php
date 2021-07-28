<div>
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Booking to Cart Comparison
                </h3>
            </div>

            <div class="card-toolbar">
                <div class="input-group">
                    <input wire:model="search" type="text" class="form-control" placeholder="Search item." />
                    <div class="input-group-append">
                        <button class="btn btn-secondary" type="submit">Search</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-body">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12 table-responsive">
                        @if ($bookingItems->isNotEmpty())
                            <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <tr>
                                        <th>Item</th>
                                        <th>Ordered</th>
                                        <th>Served</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($bookingItems as $bookingItem)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @if((method_exists($bookingItem->item, 'thumbnails') 
                                                        && $bookingItem->item->thumbnails()->isNotEmpty()))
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
                                                            class="line-height-sm d-block pb-2" target="_blank">
                                                            {{ $bookingItem->item->name }}
                                                        </a>
                                                        <span class="text-muted font-weight-bold"> #{{ $bookingItem->id }} </span>
                                                    </div>
                                                </div>
                                            </td>
            
                                            <td>
                                                @foreach($bookingItem->sizes as $size)
                                                    <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                        {{ $size->pivot->total }} {{ $size->unit_of_measurement }}
                                                    </span>
                                                @endforeach
            
                                                @if($bookingItem->quantity_by_piece)
                                                    <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                        {{ $bookingItem->quantity_by_piece }} {{ App\Enums\UnitOfMeasurement::PIECE }}
                                                    </span>
                                                @endif
                                            </td>

                                            <td>
                                                @foreach($bookingItem->cartItem->sizes as $size)
                                                    <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                        {{ $size->pivot->total }} {{ $size->unit_of_measurement }}
                                                    </span>
                                                @endforeach
            
                                                @if($bookingItem->cartItem->quantity_by_piece)
                                                    <span class="text-dark-75 line-height-sm d-block pt-3 pb-3">
                                                        {{ $bookingItem->cartItem->quantity_by_piece }} {{ App\Enums\UnitOfMeasurement::PIECE }}
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            @if(method_exists($bookingItems, 'links'))
                                <div class="d-flex justify-content-center">
                                    {{ $bookingItems->links() }}
                                </div>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>