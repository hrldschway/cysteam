
<div class="card card-custom gutter-b">
    <!--begin::Header-->
    <div class="card-header pt-5 pl-5">
        <h3 class="card-title align-items-start flex-column mb-2"> Inventory Count Discrepancies</h3>
    </div>
    <!--end::Header-->
    <!--begin::Body-->
    <div class="card-body p-0">
        @if ($inventoryCountDiscrepancies->isNotEmpty())
            <!--begin::Shopping Cart-->
            <div class="table-responsive">
                <table class="table">
                    <!--begin::Cart Header-->
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 20%">Item</th>
                            <th class="text-center">Quantity</th>
                            <th class="text-center">Actual Inventory</th>
                            <th class="text-center">Discrepancy</th>
                            <th></th>
                        </tr>
                    </thead>
                    <!--end::Cart Header-->
                    <tbody>
                        @foreach($inventoryCountDiscrepancies as $inventoryCountDiscrepancy)
                            <tr class="item-wrapper">
                                <td class="align-middle">
                                <div class="d-flex align-items-center">
                                    <div class="symbol symbol-50 symbol-light-success">
                                        <div class="symbol-label font-size-h5">
                                            {{ Str::upper(substr($inventoryCountDiscrepancy->item->name, 0, 3)) }}
                                        </div>
                                    </div>
                                        <div class="ml-3">
                                            <span class="text-dark-75 line-height-sm d-block pb-1">
                                                <a href="{{ route('items.show', $inventoryCountDiscrepancy->item->id) }}">
                                                    {{ $inventoryCountDiscrepancy->item->name }}
                                                </a>
                                            </span>
                                        </div>
                                    </div>
                                </td>
                                <td class="align-middle">
                                    <div class="text-center">
                                        <span>{{ $inventoryCountDiscrepancy->quantity }}</span>
                                    </div>
                                </td>
                                <td class="align-middle font-weight-bolder d-flex-inline">
                                    @if (!$inventoryCountDiscrepancy->generalInventory)
                                        @livewire('inventory-count-discrepancies.inventory-count-discrepancy-data', 
                                        ['inventoryCountDiscrepancyId' => $inventoryCountDiscrepancy->id,
                                        'columnName' => 'actual_inventory',
                                        'value' => $inventoryCountDiscrepancy->actual_inventory], 
                                        key('inventoryCountDiscrepancy-' . $inventoryCountDiscrepancy->id . '-actual_inventory'))
                                    @else
                                        <div class="text-center">
                                            <span>{{ $inventoryCountDiscrepancy->actual_inventory }}</span>
                                        </div>
                                    @endif
                                </td>
                                <td class="align-middle font-weight-bolder d-flex-inline">
                                    @livewire('inventory-count-discrepancies.inventory-count-discrepancy-data', 
                                        ['inventoryCountDiscrepancyId' => $inventoryCountDiscrepancy->id,
                                        'columnName' => 'discrepancy',
                                        'value' => $inventoryCountDiscrepancy->discrepancy], 
                                        key('inventoryCountDiscrepancy-' . $inventoryCountDiscrepancy->id . '-discrepancy'))
                                </td>
                                <td>
                                    @if (!$inventoryCountDiscrepancy->generalInventory)
                                        <a href="{{ route('inventoryCountDiscrepancies.saveToGeneralInventory', $inventoryCountDiscrepancy->id) }}" class="btn btn-primary font-weight-bolder">
                                            Save
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <!--end::Shopping Cart-->
        @endif
    </div>
    <!--end::Body-->
</div>
