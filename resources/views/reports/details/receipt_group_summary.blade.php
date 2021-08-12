<div class="col-md-12 mb-5 no-printme">
    @foreach($carts as $cart)
        <a wire:click="receipt({{ $cart->id }})" class="btn btn-hover-transparent-warning font-weight-bold mr-2">
            #{{ $cart->reference_number }}
        </a>
    @endforeach
</div>

@if ($receiptItems)
    <div class="col-md-12 no-printme">
        <div class="card card-custom mb-10">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label"> Receipt Details </h3>
                </div>
                <div class="card-toolbar">
                    <a wire:click="closeReceipt()" class="btn btn-transparent btn-sm"><i class="text-dark-50 flaticon2-cross"></i></a>
                </div>
            </div>

            <div class="card-body">
                <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                    <div class="row">
                        <div class="col-md-12">
                            <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <tr>
                                        <th>Item Name</th>
                                        <th>Warehouse</th>
                                        <th>Quantity</th>
                                        <th>UOM</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <h5>
                                    Receipt No.: {{ $receiptNumber }}
                                </h5>
                                    @foreach ($receiptItems as $receiptItem)
                                        <tr>
                                            <td class="text-center">
                                                <div class="d-flex align-items-center">
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            {{ $receiptItem->item->name }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>

                                            <td class="text-center">
                                                <div class="d-flex align-items-center">
                                                    <div class="ml-3">
                                                        @foreach ($receiptItem->item->inventories as $inventory)
                                                            @if (!empty($inventory->warehouse))
                                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                                    {{ $inventory->warehouse->name }}
                                                                </span>
                                                            @else
                                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                                    No warehouse
                                                                </span>
                                                            @endif
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </td>

                                            <td class="text-center">
                                                <div class="d-flex align-items-center">
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            {{ $receiptItem->quantity }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>

                                            <td class="text-center">
                                                <div class="d-flex align-items-center">
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            {{ $receiptItem->unit_of_measurement }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            @if(method_exists($receiptItems, 'links'))
                                <div class="d-flex justify-content-center">
                                    {{ $receiptItems->links() }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif

<div class="col-md-12">
    <div class="card card-custom mb-10">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Items
                </h3>
            </div>
            <div class="card-toolbar">
                <button type="button" class="btn btn-primary font-weight-bold float-right no-printme" onclick="window.print();"><i class="icon-xl la la-receipt"></i>
                    Print
                </button>
            </div>
        </div>

        <div class="card-body">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12">
                        <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Item Name</th>
                                    <th>Warehouse</th>
                                    <th class="text-center">Quantity</th>
                                    <th class="text-center">UOM</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($items as $item)
                                    <tr>
                                        <td class="text-left">
                                            <div class="ml-3">
                                                <span class="text-dark-75 line-height-sm d-block pb-2">
                                                    {{ $item['name'] }}
                                                </span>
                                            </div>
                                        </td>

                                        <td class="text-left">
                                            <div class="ml-3">
                                                @foreach ($item['warehouses'] as $key => $warehouse)
                                                    @if (!is_null($warehouse['warehouse']))
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            {{ $warehouse['warehouse'] }}
                                                        </span>
                                                    @else
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            No warehouse
                                                        </span>
                                                    @endif
                                                @endforeach
                                            </div>
                                        </td>

                                        <td class="text-center">
                                            <div class="ml-3">
                                                @foreach ($item['quantities'] as $key => $quantity)
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $quantity }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        </td>

                                        <td class="text-center">
                                            <div class="ml-3">
                                                @foreach ($item['measurements'] as $key => $measurement)
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $measurement }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer">
            @foreach($carts as $cart)
                <span class="m-2"> #{{ $cart->reference_number }} </span>
            @endforeach
        </div>
    </div>
</div>
