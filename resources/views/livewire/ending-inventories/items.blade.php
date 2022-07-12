<div class="row">
    <div class="col">
        <div class="card card-custom mb-10 mt-5">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label">
                        Item Ending Inventories
                    </h3>
                </div>
                <div class="d-flex">
                    <div class="d-flex align-items-center">
                        <a href="{{ route('endingInventories.export', $endingInventory->id) }}" class="btn btn-primary font-weight-bolder mr-2">
                            <i class="icon-xl la la-receipt"></i> Export
                        </a>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                    <div class="row">
                        <div class="col-md-12 table-responsive">
                            <!--begin: Datatable-->
                            <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <tr>
                                        <th>Item</th>
                                        <th class="text-center">Beginning Inventory</th>
                                        <th class="text-center">Purchases</th>
                                        <th class="text-center">Sales Return</th>
                                        <th class="text-center">Inventory Adjustment</th>
                                        <th class="text-center">Item Sold</th>
                                        <th class="text-center">Ending Inventory</th>
                                        <th class="text-center">Cost Per Unit</th>
                                        <th class="text-center">Cost Of Sales</th>
                                        <th class="text-center">Cost Ending Inventory</th>
                                        <th></th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach($itemEndingInventories as $itemEndingInventory)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @if((method_exists($itemEndingInventory->item, 'thumbnails') && $itemEndingInventory->item->thumbnails()->isNotEmpty()))
                                                        <img src="{{ $itemEndingInventory->item->thumbnails()->first()->thumbnail_url }}" class="img-thumbnail text-center" style="height: 50px">
                                                    @else
                                                        <div class="symbol symbol-50 symbol-light-success">
                                                            <div class="symbol-label font-size-h5">
                                                                @if($itemEndingInventory->item)
                                                                    {{ strToUpper(substr($itemEndingInventory->item->name, 0, 3)) }}
                                                                @endif
                                                            </div>
                                                        </div>
                                                    @endif
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            @if($itemEndingInventory->item)
                                                                <a href="{{ route('items.show', $itemEndingInventory->item->id) }}">
                                                                    {{ $itemEndingInventory->item->name }}
                                                                </a>
                                                            @endif
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="text-center pb-2">
                                                    {{ $itemEndingInventory->beginning_inventory }}
                                                </div>
                                            </td>

                                            <td>
                                                <div class="text-center pb-2">
                                                    {{ $itemEndingInventory->purchase }}
                                                </div>
                                            </td>

                                            <td>
                                                <div class="text-center pb-2">
                                                    {{ $itemEndingInventory->sales_return }}
                                                </div>
                                            </td>

                                            <td>
                                                <div class="text-center pb-2">
                                                    {{ $itemEndingInventory->inventory_adjustment }}
                                                </div>
                                            </td>

                                            <td>
                                                <div class="text-center pb-2">
                                                    {{ $itemEndingInventory->item_sold }}
                                                </div>
                                            </td>

                                            <td>
                                                <div class="text-center pb-2">
                                                    {{ $itemEndingInventory->ending_inventory }}
                                                </div>
                                            </td>

                                            <td>
                                                <div class="text-center pb-2">
                                                    @money($itemEndingInventory->cost_per_unit ?? 0, 'PHP')
                                                </div>
                                            </td>

                                            <td>
                                                <div class="text-center pb-2">
                                                    @money($itemEndingInventory->cost_of_sales ?? 0, 'PHP')
                                                </div>
                                            </td>

                                            <td>
                                                <div class="text-center pb-2">
                                                    @money($itemEndingInventory->cost_ending_inventory ?? 0, 'PHP')
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            @if(method_exists($itemEndingInventories, 'links'))
                                <div class="d-flex justify-content-center">
                                    {{ $itemEndingInventories->links() }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>