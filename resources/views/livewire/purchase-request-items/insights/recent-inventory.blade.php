<div class="card card-custom mb-8">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Recent Inventory Entries
            </h3>
        </div>
    </div>
    <div class="card-body py-3">
        <div class="dataTables_wrapper dt-bootstrap4 no-footer">
            <div class="row">
                <div class="col-md-12 table-responsive">
                    <table
                        class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                        <thead>
                            <th class="pt-0">Quantity</th>
                            <th class="pt-0 text-center">Purchase Date</th>
                            <th class="pt-0 text-center">Source</th>
                        </thead>
                        <tbody>
                            @foreach ($itemInventories as $itemInventory)
                                <tr>
                                    <td>
                                        <span>{{ $itemInventory->quantity }}</span>
                                    </td>
                                    <td class="text-center">
                                        @if ($itemInventory->purchase_date)
                                            <span>{{ date('F j, Y', strtotime($itemInventory->purchase_date)) }}</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                            @if ($itemInventory->purchaseOrderItem)
                                                <a
                                                    href="{{ route('purchaseOrders.show', $itemInventory->purchaseOrderItem->purchaseOrder->id) }}">
                                                    {{ $itemInventory->purchaseOrderItem->purchaseOrder->name }}
                                                    ({{ $itemInventory->purchaseOrderItem->purchaseOrder->purchase_order_no }})
                                                </a>
                                            @elseif ($itemInventory->floatingInventory)
                                                <span>Floating Inventory</span>
                                            @elseif ($itemInventory->source)
                                                @switch($itemInventory->source_type)
                                                    @case(App\Models\InventoryWithdrawal::class)
                                                        <a
                                                            href="{{ route('inventoryWithdrawals.show', $itemInventory->source->id) }}">
                                                            <span> Inventory Withdrawal </span>
                                                        </a>
                                                    @break

                                                    @case(App\Models\FloatingInventory::class)
                                                        <span> Floating Inventory </span>
                                                    @break

                                                    @case(App\Models\InventoryCountDiscrepancy::class)
                                                        <a
                                                            href="{{ route('inventoryCountDiscrepancies.index', $itemInventory->source->id) }}">
                                                            <span> Inventory Count Discrepancy </span>
                                                        </a>
                                                    @break
                                                    @default
                                                @endswitch
                                            @else
                                                <a href="{{ route('inventories.show', $itemInventory->id) }}" target="_blank">
                                                    Inventory
                                                </a>
                                            @endif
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