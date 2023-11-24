<div class="card card-custom mb-8">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Recent Inventory Entries
            </h3>
        </div>
    </div>
    <div class="card-body py-3">
        @if ($itemInventories->isNotEmpty())
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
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
                
                @if (method_exists($itemInventories, 'links'))
                    <div class="d-flex justify-content-center">
                        {{ $itemInventories->links() }}
                    </div>
                @endif
            </div>
        @else
            <div class="w-100 d-flex justify-content-center">
                <div class="d-flex flex-col align-items-center">
                    <span class="svg-icon svg-icon-primary svg-icon-5x"><!--begin::Svg Icon | path:C:\wamp64\www\keenthemes\legacy\metronic\theme\html\demo1\dist/../src/media/svg/icons\Files\Deleted-folder.svg--><svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                        <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                            <rect x="0" y="0" width="24" height="24"/>
                            <path d="M3.5,21 L20.5,21 C21.3284271,21 22,20.3284271 22,19.5 L22,8.5 C22,7.67157288 21.3284271,7 20.5,7 L10,7 L7.43933983,4.43933983 C7.15803526,4.15803526 6.77650439,4 6.37867966,4 L3.5,4 C2.67157288,4 2,4.67157288 2,5.5 L2,19.5 C2,20.3284271 2.67157288,21 3.5,21 Z" fill="#000000" opacity="0.3"/>
                            <path d="M10.5857864,14 L9.17157288,12.5857864 C8.78104858,12.1952621 8.78104858,11.5620972 9.17157288,11.1715729 C9.56209717,10.7810486 10.1952621,10.7810486 10.5857864,11.1715729 L12,12.5857864 L13.4142136,11.1715729 C13.8047379,10.7810486 14.4379028,10.7810486 14.8284271,11.1715729 C15.2189514,11.5620972 15.2189514,12.1952621 14.8284271,12.5857864 L13.4142136,14 L14.8284271,15.4142136 C15.2189514,15.8047379 15.2189514,16.4379028 14.8284271,16.8284271 C14.4379028,17.2189514 13.8047379,17.2189514 13.4142136,16.8284271 L12,15.4142136 L10.5857864,16.8284271 C10.1952621,17.2189514 9.56209717,17.2189514 9.17157288,16.8284271 C8.78104858,16.4379028 8.78104858,15.8047379 9.17157288,15.4142136 L10.5857864,14 Z" fill="#000000"/>
                        </g>
                    </svg><!--end::Svg Icon--></span>
                    <span class="text-md text-dark">No data found.</span>
                </div>
            </div>
        @endif
    </div>
</div>