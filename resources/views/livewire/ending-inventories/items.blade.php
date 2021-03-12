<div class="row">
    <div class="col">
        <div class="card card-custom mb-10 mt-5">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label">
                        Ending Inventories
                    </h3>
                </div>
                <div class="card-toolbar">

                </div>
            </div>

            <div class="card-body">
                <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                    <div class="row">
                        <div class="col-md-12">
                            <!--begin: Datatable-->
                            <table class="table table-responsive-md table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <tr>
                                        <th>Item</th>
                                        <th class="text-center">Beginning Inventory</th>
                                        <th class="text-center">Purchases</th>
                                        <th class="text-center">Sales Return</th>
                                        <th class="text-center">Inventory Adjustment</th>
                                        <th class="text-center">Item Sold</th>
                                        <th class="text-center">Ending Inventory</th>
                                        <th class="text-center">CPU</th>
                                        <th class="text-center">COS</th>
                                        <th class="text-center">Cost, Ending</th>
                                        <th></th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach($endingInventories as $endingInventory)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @if((method_exists($endingInventory->item, 'thumbnails') && $endingInventory->item->thumbnails()->isNotEmpty()))
                                                        <img src="{{ $endingInventory->item->thumbnails()->first()->thumbnail_url }}" class="img-thumbnail text-center" style="height: 50px">
                                                    @else
                                                        <div class="symbol symbol-50 symbol-light-success">
                                                            <div class="symbol-label font-size-h5">
                                                                @if($endingInventory->item)
                                                                    {{ strToUpper(substr($endingInventory->item->name, 0, 3)) }}
                                                                @endif
                                                            </div>
                                                        </div>
                                                    @endif
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            @if($endingInventory->item)
                                                                <a href="{{ route('items.show', $endingInventory->item->id) }}">
                                                                    {{ $endingInventory->item->name }}
                                                                </a>
                                                            @endif
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="text-center pb-2">
                                                    {{ $endingInventory->beginning_inventory }}
                                                </div>
                                            </td>

                                            <td>
                                                <div class="text-center pb-2">
                                                    {{ $endingInventory->purchase }}
                                                </div>
                                            </td>

                                            <td>
                                                <div class="text-center pb-2">
                                                    {{ $endingInventory->sales_return }}
                                                </div>
                                            </td>

                                            <td>
                                                <div class="text-center pb-2">
                                                    {{ $endingInventory->inventory_adjustment }}
                                                </div>
                                            </td>

                                            <td>
                                                <div class="text-center pb-2">
                                                    {{ $endingInventory->items_sold }}
                                                </div>
                                            </td>

                                            <td>
                                                <div class="text-center pb-2">
                                                    @php $endingInventoryTotal = ($endingInventory->beginning_inventory 
                                                        + $endingInventory->purchase
                                                        + $endingInventory->sales_return) 
                                                        - ($endingInventory->inventory_adjustment
                                                        + $endingInventory->items_sold) 
                                                    @endphp
                                                    {{ $endingInventoryTotal }}
                                                </div>
                                            </td>

                                            <td>
                                                <div class="text-center pb-2">
                                                    Cost Per Unit
                                                </div>
                                            </td>

                                            <td>
                                                <div class="text-center pb-2">
                                                    Cost Of Sales
                                                </div>
                                            </td>

                                            <td>
                                                <div class="text-center pb-2">
                                                    Cost Ending Inventory
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                            @if(method_exists($endingInventories, 'links'))
                                <div class="d-flex justify-content-center">
                                    {{ $endingInventories->links() }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>