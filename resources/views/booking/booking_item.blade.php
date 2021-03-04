<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Booking Item
            </h3>
        </div>
        <div class="card-toolbar">
            <!--begin::Button-->
            <a href="{{ route('bookingItems.create', $booking->id) }}" class="btn btn-primary font-weight-bolder">
                <i class="icon-xl la la-plus" text-success mr-5></i>New Item
            </a>
            <!--end::Button-->
        </div>
    </div>
    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12">
                    @if ($bookingItems->isNotEmpty())
                        <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>Quantity</th>
                                    <th>Price</th>
                                    <th>Total Price</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($bookingItems as $bookingItem)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="symbol symbol-50 symbol-light-success">
                                                    <div class="symbol-label font-size-h5">{{ strToUpper(substr($bookingItem->item->name, 0, 3)) }}</div>
                                                </div>
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $bookingItem->item->name }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="ml-3">
                                                <span class="line-height-sm d-block pb-2">
                                                    {{ $bookingItem->quantity }}
                                                </span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="ml-3">
                                                <span class="line-height-sm d-block pb-2">
                                                    @money($bookingItem->price ?? 0, 'PHP')
                                                </span>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="ml-3">
                                                <span class="line-height-sm d-block pb-2">
                                                    @money($bookingItem->total_price ?? 0, 'PHP')
                                                </span>
                                            </div>
                                        </td>
                                        <td class="text-right">
                                            <a href="{{ route('bookingItems.edit', [$booking->id, $bookingItem->id]) }}" class="btn btn-sm btn-clean btn-icon"> 
                                                <i class="la la-edit"></i>
                                            </a>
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