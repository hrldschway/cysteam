<div class="card card-custom mb-10">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">Inventories</h3>
        </div>
        <div class="card-toolbar">
            @if(auth()->user()->hasRole('Super Admin')) {{-- To update --}}
                <a href="{{ route('inventories.create', ['from' => url()->current(), 'itemId' => $item->id]) }}" class="btn btn-primary">
                    <i class="icon-xl la la-plus" text-success mr-5></i> Add Inventory
                </a>
            @endif
        </div>
    </div>

    <div class="card-body">
        <div class="row justify-content-end">
            <div class="w-100">
                <form action="{{ route(request()->route()->getName(), request()->route()->parameters()) }}" method="GET">
                    <div class="form-group">
                        <div class="input-group">
                            <input type="text" class="form-control" name="searchInventory" value="{{ request()->searchInventory }}" placeholder="Search for..."/>

                            <div class="input-group-append">
                                <button class="btn btn-secondary" type="submit">Search</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12 table-responsive">
                    @if($inventories->isNotEmpty())
                        <!--begin: Datatable-->
                        <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th>Purchase Price</th>
                                    <th>Quantity</th>
                                    <th>Warehouse</th>
                                    <th>Purchase Date</th>
                                    <th>Source</th>
                                    <th></th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($inventories as $inventory)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if ($item->thumbnails()->isNotEmpty())
                                                    <img src="{{ $item->thumbnails()->first()->thumbnail_url }}" class="img-thumbnail text-center" style="height: 50px" alt="{{ $item->name }} photo.">
                                                @else
                                                    <div class="symbol symbol-50 symbol-light-success">
                                                        <div class="symbol-label font-size-h5">
                                                            {{ strToUpper(substr($item->name, 0, 3)) }}
                                                        </div>
                                                    </div>
                                                @endif
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $item->name }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        @money($inventory->purchase_price ?? 0, 'PHP')
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $inventory->quantity }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        {{-- <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $inventory->trade_type }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td> --}}

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        @if ($inventory->warehouse)
                                                            <a href="{{ route('warehouses.show', $inventory->warehouse->id) }}">{{ $inventory->warehouse->name }}</a>
                                                        @endif
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            @if($inventory->purchase_date)
                                                <div class="d-flex align-items-center">
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            {{ Carbon\Carbon::parse($inventory->purchase_date)->diffForHumans() }}
                                                        </span>
                                                    </div>
                                                </div>
                                            @endif
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        @if ($inventory->purchaseOrderItem)
                                                            <a href="{{ route('purchaseOrders.show', $inventory->purchaseOrderItem->purchaseOrder->id) }}">
                                                                {{ $inventory->purchaseOrderItem->purchaseOrder->name }}
                                                                ({{ $inventory->purchaseOrderItem->purchaseOrder->purchase_order_no }})
                                                            </a>
                                                        @elseif ($inventory->floatingInventory) 
                                                            <span>Floating Inventory</span>
                                                        @elseif ($inventory->source)
                                                            @switch($inventory->source_type)
                                                                @case(App\Models\InventoryWithdrawal::class)
                                                                    <a href="{{ route('inventoryWithdrawals.show', $inventory->source->id) }}">
                                                                        <span> Inventory Withdrawal </span>
                                                                    </a>
                                                                    @break

                                                                @case(App\Models\FloatingInventory::class)
                                                                    <span> Floating Inventory </span>
                                                                    @break
                                                                
                                                                @case(App\Models\InventoryCountDiscrepancy::class)
                                                                    <a href="{{ route('inventoryCountDiscrepancies.index', $inventory->source->id) }}">
                                                                        <span> Inventory Count Discrepancy </span>
                                                                    </a>
                                                                    @break
                                                                @default
                                                            @endswitch
                                                        @endif
                                                    </span>
                                                </div>
                                            </div>
                                        </td>

                                        {{-- <td>
                                            <div class="d-flex align-items-center">
                                                <div class="ml-3">
                                                    <span class="text-dark-75 line-height-sm d-block pb-2">
                                                        {{ $inventory->state }}
                                                    </span>
                                                </div>
                                            </div>
                                        </td> --}}

                                        <td>
                                            <div class="d-inline-flex">
                                                <a href="{{ route('inventories.show', $inventory->id) }}"
                                                    class="btn btn-sm btn-clean btn-icon">
                                                    <i class="la la-eye"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif

                    @if(method_exists($inventories, 'links'))
                        <div class="d-flex justify-content-center">
                            {{ $inventories->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
