<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Trucking Item
            </h3>
        </div>
        <div class="card-toolbar">
            <!--begin::Button-->
            @if ($trucking->is_closed != 1)
                <a href="{{ route('truckingItems.create', $trucking->id) }}" class="btn btn-primary font-weight-bolder">
                    <i class="icon-xl la la-plus" text-success mr-5></i>New Item
                </a>
            @endif
            <!--end::Button-->
        </div>
    </div>
    <div class="card-body">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12">
                    @if ($truckingItems->isNotEmpty())
                        <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>Quantity</th>
                                    <th>Price</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($truckingItems as $truckingItem)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="symbol symbol-50 symbol-light-success">
                                                    <div class="symbol-label font-size-h5">{{ strToUpper(substr($truckingItem->item->name, 0, 3)) }}</div>
                                                </div>
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $truckingItem->item->name }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            @foreach($truckingItem->sizes as $size)
                                                <div class="ml-3">
                                                    <span class="line-height-sm d-block pb-2">
                                                        {{ $size->quantity * $size->pivot->total }}
                                                    </span>
                                                </div>
                                            @endforeach
                                            @if($truckingItem->piece_quantity > 0)
                                                <div class="ml-3">
                                                    <span class="line-height-sm d-block pb-2">
                                                        {{ $truckingItem->piece_quantity }}
                                                    </span>
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="ml-3">
                                                <span class="line-height-sm d-block pb-2">
                                                    @money($truckingItem->price ?? 0, 'PHP')
                                                </span>
                                            </div>
                                        </td>
                                        @if ($trucking->is_closed != 1)
                                            <td class="text-right">
                                                <a href="{{ route('truckingItems.edit', [$trucking->id, $truckingItem->id]) }}" class="btn btn-sm btn-clean btn-icon"> 
                                                    <i class="la la-edit"></i>
                                                </a>
                                            </td>
                                        @endif
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="d-flex justify-content-center">
                            {{ $truckingItems->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>