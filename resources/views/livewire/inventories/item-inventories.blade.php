<div>
    @if (session()->has('message'))
        <div class="alert alert-success alert-styled-left alert-dismissible">
            <div>
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
                <div class="text-md">{{ session('message') }}</div>
            </div>
        </div>
    @endif

    <div class="row mb-5">
        <div class="col-xl-3">
            <div class="card card-custom card-stretch">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="font-size-h3 font-weight-bolder">
                                @php
                                    $number = $inventories->sum('quantity');
                                    $totalQuantity = ($number == intval($number)) ? number_format($number, 0) : number_format($number, 3);
                                @endphp
                                {{ $totalQuantity }}
                            </div>
                            <div class="text-black-50 font-size-h6 font-weight-bold">Total Quantity</div>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="flaticon-open-box text-success icon-3x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3">
            <div class="card card-custom card-stretch">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <div class="font-size-h3 font-weight-bolder">@money($inventories->sum('amount'), 'PHP')</div>
                            <div class="text-black-50 font-size-h6 font-weight-bold">Total Cost</div>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="flaticon-coins text-warning icon-3x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-custom gutter-b">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <div class="input-group">
                    <input wire:model="search" type="text" class="form-control" placeholder="Search for..." />

                    <div class="input-group-append">
                        <button class="btn btn-sm btn-secondary" type="submit">Search</button>
                    </div>
                </div>
            </div>
            <div class="card-toolbar">
                <a href="{{ route('inventories.create', ['from' => url()->current(), 'itemId' => isset($itemId) ? $itemId : request()->itemId]) }}"
                    class="btn btn-sm btn-primary">
                    <i class="icon-md la la-plus" text-success mr-5></i> Create Inventory
                </a>
            </div>
        </div>
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    Inventories
                </h3>
                <div class="card-toolbar">
                    <x-jet-dialog-modal wire:model="isModal">
                        <x-slot name="title">
                            Update Cost
                        </x-slot>

                        <x-slot name="content">
                            @include('livewire.inventories.update-purchase-price')
                        </x-slot>

                    </x-jet-dialog-modal>
                </div>
            </div>

            <div class="card-toolbar">
                <div wire:ignore>
                    <div class="input-group mr-2">
                        <select wire:model="sortBy" name="sort" id="sort"
                            class="form-control searchable-select">
                            <option value="none">None</option>
                            <option value="desc">Highest</option>
                            <option value="asc">Lowest</option>
                        </select>
                        <div class="input-group-append">
                            <span class="input-group-text" type="submit">Sort by<i class="la la-filter"></i></span>
                        </div>
                    </div>
                </div>

                <div wire:ignore>
                    <div class="input-group">
                        <select wire:model="selectedCostFilter" name="cost_filter" id="cost_filter"
                            class="form-control searchable-select">
                            <option value="All">All</option>
                            <option value="zero-cost">Zero Cost</option>
                        </select>
                        <div class="input-group-append">
                            <span class="input-group-text" type="submit">Filter by<i class="la la-filter"></i></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-body pt-0">
            <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                <div class="row">
                    <div class="col-md-12 table-responsive">
                        @if ($inventories->isNotEmpty())
                            <!--begin: Datatable-->
                            <table
                                class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <tr>
                                        <th>Item</th>
                                        <th>Cost</th>
                                        <th>Quantity</th>
                                        <th>Amount</th>
                                        <th>Warehouse</th>
                                        <th>Purchase Date</th>
                                        <th>Source</th>
                                        <th></th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($inventories as $inventory)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @if ($inventory->item->thumbnails()->isNotEmpty())
                                                        <img src="{{ $inventory->item->thumbnails()->first()->thumbnail_url }}"
                                                            class="img-thumbnail text-center" style="height: 50px"
                                                            alt="{{ $inventory->item->name }} photo.">
                                                    @else
                                                        <div class="symbol symbol-50 symbol-light-success">
                                                            <div class="symbol-label font-size-h5">
                                                                {{ strToUpper(substr($inventory->item->name, 0, 3)) }}
                                                            </div>
                                                        </div>
                                                    @endif
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            <a
                                                                href="{{ route('items.show', $inventory->item->id) }}">{{ $inventory->item->name }}</a>
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="d-inline-flex">
                                                    <span class="mt-2">
                                                        @money($inventory->purchase_price ?? 0, 'PHP')
                                                    </span>
                                                    <a wire:click="openEditModal({{ $inventory->id }})"
                                                        class="btn btn-sm btn-clean btn-icon" style="cursor:pointer">
                                                        <i class="la la-edit text-primary"></i>
                                                    </a>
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
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            @money($inventory->amount ?? 0, 'PHP')
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="ml-3">
                                                        <span class="text-dark-75 line-height-sm d-block pb-2">
                                                            @if ($inventory->warehouse)
                                                                <a
                                                                    href="{{ route('warehouses.show', $inventory->warehouse->id) }}">{{ $inventory->warehouse->name }}</a>
                                                            @endif
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>

                                            <td>
                                                @if ($inventory->purchase_date)
                                                    <div class="d-flex align-items-center">
                                                        <div class="ml-3">
                                                            <span class="text-dark-75 line-height-sm d-block pb-2">
                                                                {{ \Carbon\Carbon::parse($inventory->purchase_date)->format('M/d/Y') }}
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
                                                                <a
                                                                    href="{{ route('purchaseOrders.show', $inventory->purchaseOrderItem->purchaseOrder->id) }}">
                                                                    {{ $inventory->purchaseOrderItem->purchaseOrder->name }}
                                                                    ({{ $inventory->purchaseOrderItem->purchaseOrder->purchase_order_no }})
                                                                </a>
                                                            @elseif ($inventory->floatingInventory)
                                                                <span>Floating Inventory</span>
                                                            @elseif ($inventory->source)
                                                                @switch($inventory->source_type)
                                                                    @case(App\Models\Inventory::class)
                                                                        <a href="{{ route('inventories.show', $inventory->source_id) }}"
                                                                            target="_blank">
                                                                            Split Inventory of Inventory
                                                                            #{{ $inventory->source_id }}
                                                                        </a>
                                                                    @break

                                                                    @case(App\Models\InventoryWithdrawal::class)
                                                                        <a
                                                                            href="{{ route('inventoryWithdrawals.show', $inventory->source->id) }}">
                                                                            <span> Inventory Withdrawal </span>
                                                                        </a>
                                                                    @break

                                                                    @case(App\Models\FloatingInventory::class)
                                                                        <span> Floating Inventory </span>
                                                                    @break

                                                                    @case(App\Models\InventoryCountDiscrepancy::class)
                                                                        <a
                                                                            href="{{ route('inventoryCountDiscrepancies.index', $inventory->source->id) }}">
                                                                            <span> Inventory Count Discrepancy </span>
                                                                        </a>
                                                                    @break

                                                                    @case(App\Models\SalesReturnItem::class)
                                                                        <a
                                                                            href="{{ route('salesReturns.show', $inventory->source->id) }}">
                                                                            <span> Sales Return </span>
                                                                        </a>
                                                                    @break

                                                                    @default
                                                                @endswitch
                                                            @endif
                                                        </span>
                                                    </div>
                                                </div>
                                            </td>

                                            <td class="text-right">
                                                <div class="d-inline-flex">
                                                    <a href="{{ route('inventories.edit', $inventory->id) }}"
                                                        class="btn btn-sm btn-clean btn-icon">
                                                        <i class="la la-pencil"></i>
                                                    </a>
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

                        @if (method_exists($inventories, 'links'))
                            <div class="d-flex justify-content-center">
                                {{ $inventories->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $('#sort').on('change', function(e) {
            @this.set('sortBy', e.target.value);
        });

        $('#cost_filter').on('change', function(e) {
            @this.set('selectedCostFilter', e.target.value);
        });
    </script>
@endpush
