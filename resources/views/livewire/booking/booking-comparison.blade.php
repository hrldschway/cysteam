<div>
    <div class="col-md-12 d-flex justify-content-between align-items-start">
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
                            {{-- @if ($bookings->isNotEmpty()) --}}
                            <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <tr>
                                        <th class="text-left">Item</th>
                                        <th class="text-left">Qty</th>
                                        <th class="text-right">UOM</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($booking->bookingItems as $bookingItem)
                                    <tr>
                                        <td class="text-left">
                                            <div class="d-flex align-items-center">
                                                <div class="symbol symbol-50 symbol-light-success">
                                                    <div class="symbol-label font-size-h5">
                                                        {{ strToUpper(substr($bookingItem->item->name, 0, 3)) }}</div>
                                                </div>
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $bookingItem->item->name }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-left">
                                            <span>
                                                {{ $bookingItem->quantity }}
                                            </span>
                                        </td>
                                        <td class="text-right">
                                            <span>
                                                OUM
                                            </span>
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

        <div class="align-self-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-15 w-40" style="width:" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
              </svg>
        </div>


{{-- <-- Inventory --> --}}

<div class="col-md-5">
    <div class="col-md-12 card card-custom mb-10">
        <div class="card-header flex-wrap d-flex justify-content-between">
            <div class="card-title">
                <h3 class="card-label">
                    Inventory
                </h3>
            </div>
        </div>
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12 table-responsive">
                    {{-- @if ($bookings->isNotEmpty()) --}}
                    <table
                        class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                        <thead>
                            <tr>
                                <th class="text-left">Item</th>
                                <th class="text-left">Qty</th>
                                <th class="text-left">UOM</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($booking->bookingItems as $bookingItem)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="symbol symbol-50 symbol-light-success">
                                            <div class="symbol-label font-size-h5">
                                                {{ strToUpper(substr($bookingItem->item->name, 0, 3)) }}</div>
                                        </div>
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                {{ $bookingItem->item->name }}
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-left">
                                    <span>
                                        {{ $bookingItem->quantity }}
                                    </span>
                                </td>
                                <td class="text-left">
                                    <span>
                                        UOM
                                    </span>
                                </td>
                                <td class="text-right">
                                    @if ($bookingItem->item->inventories->sum('quantity') >= $bookingItem->quantity)
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-success" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                      </svg>
                                    @else
                                        <span class="text-danger text-nowrap">{{ $bookingItem->item->inventories->sum('quantity') }} remaining!</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    {{-- @endif --}}
                </div>
            </div>
        </div>
    </div>
</div>
        
    </div>
</div>
