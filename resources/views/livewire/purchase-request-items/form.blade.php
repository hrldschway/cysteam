<div class="row">
    <div class="col-md-6">
        <!--begin::Card-->
        <div class="card card-custom gutter-b example example-compact">
            <div class="card-header">
                <h3 class="card-title">
                    @if ($purchaseRequestItemId)
                        Edit
                    @else
                        Create
                    @endif
                    Purchase Request Item
                </h3>
            </div>

            <div class="card-body">
                <!--begin::Form-->
                <form method="POST" wire:submit.prevent="store">
                    @csrf

                    {{-- Item --}}
                    @if (!$purchaseRequestItemId)
                        <div class="form-group row">
                            <label for="item_id" class="col-md-4 col-form-label text-md-right">Item:</label>

                            <div class="col-md-6">
                                <div wire:ignore>
                                    <select wire:model="selectedItem"
                                        class="form-control @error('selectedItem') is-invalid @enderror" id="item"
                                        required>
                                        <option value=""></option>
                                        @foreach ($items as $item)
                                            <option value="{{ $item->id }}" @if ($purchaseRequestItemId == $item->id)
                                                selected
                                        @endif>
                                        {{ ucwords($item->name) }}
                                        {{ $item->brand ? '(' . $item->brand->name . ')' : '' }}
                                        </option>
                    @endforeach
                    </select>
            </div>

            @error('selectedItem')
                <span class="error" role="alert">
                    <strong class="text-danger">{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
@else
    <div class="form-group row">
        <label for="item_id" class="col-md-4 col-form-label text-md-right">Item:</label>
        <label for="item_id" class="col-md-6 col-form-label text-right pr-7">
            {{ object_get($purchaseRequestItem->item, 'name', null) }}
            {{ $purchaseRequestItem->item->brand ? '(' . $purchaseRequestItem->item->brand->name . ')' : '' }}
        </label>
        <input type="hidden" id="item_id" value="{{ $purchaseRequestItem->item_id }}" />
    </div>
    @endif
    {{-- Item --}}

    {{-- Supplier --}}
    <div class="form-group row">
        <label for="supplier_id" class="col-md-4 col-form-label text-md-right">Supplier with Price:</label>
        <div class="col-md-6">
            <select wire:model="selectedSupplier" class="form-control" id="supplier">
                <option value="" @if ($selectedItem || object_get($purchaseRequestItem, 'item_id', false)) disabled @endif>Select a supplier.</option>
                @foreach ($supplierItems as $supplierItem)
                    <option value="{{ $supplierItem->supplier_id }}" @if (object_get($purchaseRequestItem, 'supplier_id', 0) == $supplierItem->id)
                        selected
                @endif>
                {{ ucwords(object_get($supplierItem->supplier, 'name', null)) }}
                - @money($supplierItem->price, 'PHP')
                </option>
                @endforeach
            </select>

            @error('supplier_id')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
    {{-- Supplier --}}

    {{-- Discount Rate --}}
    {{-- @if ($isDiscountRate)
                        <div class="form-group row">
                            <label for="discount_rate" class="col-md-4 col-form-label text-md-right">Discount Rate:</label>

                            <div class="col-md-6">
                                <span class="form-control border-0 text-right">
                                    {{ $discountRate ?? 0 }}%
                                </span>
                            </div>
                        </div>
                    @endif --}}
    {{-- Discount Rate --}}

    {{-- Discount --}}
    {{-- @if (!$isDiscountRate)
                        <div class="form-group row">
                            <label for="discount" class="col-md-4 col-form-label text-md-right">Discount:</label>

                            <div class="col-md-6">
                                <span class="form-control border-0 text-right">
                                    @money($discount ?? 0, 'PHP')
                                </span>
                            </div>
                        </div>
                    @endif --}}
    {{-- Discount --}}

    {{-- Discounted Price --}}
    {{-- <div class="form-group row">
                        <label for="discounted_price" class="col-md-4 col-form-label text-right">
                            Discounted Price:
                        </label>

                        <div class="col-md-6">
                            <span class="form-control border-0 text-right">
                                @money($discountedPrice ?? 0, 'PHP')
                            </span>
                        </div>
                    </div> --}}
    {{-- Discounted Price --}}

    {{-- Sizes --}}
    <div class="form-group row">
        <label for="size" class="col-md-4 col-form-label text-md-right">Select Sizes:</label>
        <div class="col-md-6">
            <select class="form-control" id="selectedSize">
                <option value="" disabled selected @if (($selectedItem && $selectedSupplier) || object_get($purchaseRequestItem, 'item_id', false)) disabled @endif>Select a size.</option>
                @foreach ($sizes as $size)
                    <option value="{{ $size->id }}">
                        {{ ucwords(object_get($size, 'name', null)) }}
                    </option>
                @endforeach
            </select>

            @error('selectedSizes')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
    {{-- Sizes --}}

    {{-- Selected Sizes --}}
    <div class="offset-md-1 col-md-9">
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width: 30%">Size Name</th>
                        <th class="text-center">Total Qty</th>
                        <th class="text-right" style="width: 5%"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($selectedSizes as $selectedSize)
                        <tr class="item-wrapper" style="border-bottom: 0">
                            <td class="align-middle">
                                <div class="d-inline-flex flex-column">
                                    <span>
                                        {{ object_get(App\Models\Size::find($selectedSize['id']), 'name', null) }}
                                    </span>
                                </div>
                            </td>
                            <td class="text-center align-middle">
                                <a wire:click="decreaseSelectedSize({{ $selectedSize['id'] }})"
                                    class="btn btn-xs btn-light-success btn-icon mr-2" data-element="button"
                                    data-item="1">
                                    <div wire:loading wire:target="decreaseSelectedSize({{ $selectedSize['id'] }})">
                                        <i class="spinner-border spinner-border-sm"></i>
                                    </div>
                                    <div wire:loading.remove
                                        wire:target="decreaseSelectedSize({{ $selectedSize['id'] }})">
                                        <i class="ki ki-minus icon-xs"></i>
                                    </div>
                                </a>
                                <span class="mr-2 font-weight-bolder">
                                    <input
                                        wire:change="manualSelectedSize($event.target.value, {{ $selectedSize['id'] }})"
                                        wire:model="selectedSizes.{{ $selectedSize['id'] }}.total" type="text"
                                        style="width: 30px;" class="text-center" data-element="input">
                                </span>
                                <a wire:click="increaseSelectedSize({{ $selectedSize['id'] }})"
                                    class="btn btn-xs btn-light-success btn-icon" data-element="button" data-item="1">
                                    <div wire:loading wire:target="increaseSelectedSize({{ $selectedSize['id'] }})">
                                        <i class="spinner-border spinner-border-sm"></i>
                                    </div>
                                    <div wire:loading.remove
                                        wire:target="increaseSelectedSize({{ $selectedSize['id'] }})">
                                        <i class="ki ki-plus icon-xs"></i>
                                    </div>
                                </a>
                            </td>
                            <td class="text-right align-middle font-weight-bolder">
                                <a wire:click="detachSize({{ $selectedSize['id'] }})"
                                    class="btn btn-xs btn-light-danger btn-icon mr-2">
                                    <div wire:loading wire:target="detachSize({{ $selectedSize['id'] }})">
                                        <i class="spinner-border spinner-border-sm"></i>
                                    </div>
                                    <div wire:loading.remove wire:target="detachSize({{ $selectedSize['id'] }})">
                                        <i class="ki ki-close icon-xs"></i>
                                    </div>
                                </a>
                            </td>
                        </tr>
                    @endforeach

                    <tr class="item-wrapper" style="border-bottom: 0">
                        <td class="align-middle">
                            <div class="d-inline-flex flex-column">
                                <span>Piece</span>
                            </div>
                        </td>
                        <td class="text-center align-middle">
                            <a wire:click="decreaseSelectedSize('piece')"
                                class="btn btn-xs btn-light-success btn-icon mr-2" data-element="button" data-item="1">
                                <div wire:loading wire:target="decreaseSelectedSize('piece')">
                                    <i class="spinner-border spinner-border-sm"></i>
                                </div>
                                <div wire:loading.remove wire:target="decreaseSelectedSize('piece')">
                                    <i class="ki ki-minus icon-xs"></i>
                                </div>
                            </a>
                            <span class="mr-2 font-weight-bolder">
                                <input wire:change="manualSelectedSize($event.target.value, 'piece')"
                                    wire:model="quantityByPiece" type="text" style="width: 30px;" class="text-center"
                                    data-element="input">
                            </span>
                            <a wire:click="increaseSelectedSize('piece')" class="btn btn-xs btn-light-success btn-icon"
                                data-element="button" data-item="1">
                                <div wire:loading wire:target="increaseSelectedSize('piece')">
                                    <i class="spinner-border spinner-border-sm"></i>
                                </div>
                                <div wire:loading.remove wire:target="increaseSelectedSize('piece')">
                                    <i class="ki ki-plus icon-xs"></i>
                                </div>
                            </a>
                        </td>
                        <td></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
    {{-- Selected Sizes --}}

    {{-- Quantity --}}
    <div class="form-group row">
        <label for="quantity" class="col-md-4 col-form-label text-right">Total Quantity:</label>

        <div class="col-md-6">
            <span class="form-control border-0 text-right font-weight-bold">
                {{ AttributeAccessor::format_quantity($totalQuantity) }}
            </span>
        </div>
    </div>
    {{-- Quantity --}}

    <div class="form-group row mb-0">
        <div class="col-md-6 offset-md-4 d-flex justify-content-end">
            <button type="submit" class="btn btn-primary" @if ($totalQuantity == 0) disabled @endif>
                @if ($purchaseRequestItemId)
                    Update
                @else
                    Create
                @endif
            </button>
        </div>
    </div>
    </form>
    <!--end::Form-->
</div>
</div>
<!--end::Card-->
</div>

@if ($itemInsights)
    <div class="col-md-6">
        <div class="card card-custom mb-8">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label">
                        Item Insights
                    </h3>
                </div>
            </div>
            <div class="card-body py-3">
                <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                    <tbody>
                        <tr>
                            <td class="p-0" style="border: none;">
                                <span class="font-bold" style="text-transform: none;">Selling Price:</span>
                            </td>
                            <td class="p-0" style="border: none;">
                                <span class="font-medium">
                                    @money($itemInsights['sellingPrice'] ?? 0, 'PHP')
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td class="p-0" style="border: none;">
                                <span class="font-bold" style="text-transform: none;">Available stock:</span>
                            </td>
                            <td class="p-0" style="border: none;">
                                <span class="font-medium">
                                    {{ $itemInsights['remainingStock'] }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td class="p-0" style="border: none;">
                                <span class="font-bold" style="text-transform: none;">Last sold date:</span>
                            </td>
                            <td class="p-0" style="border: none;">
                                <span class="font-medium" style="text-transform: none;">
                                    {{ $itemInsights['lastSoldDate'] }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td class="p-0" style="border: none;">
                                <span class="font-bold" style="text-transform: none;">Last purchase date:</span>
                            </td>
                            <td class="p-0" style="border: none;">
                                <span class="font-medium" style="text-transform: none;">
                                    {{ $itemInsights['lastPurchaseDate'] }}
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>
                <div class="dataTables_wrapper dt-bootstrap4 no-footer">
                    <div class="row">
                        <div class="col-md-12 table-responsive">
                            <table
                                class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                                <thead>
                                    <th class="pb-0" style="border: none;">
                                        <h6 style="text-transform: none;">Last x days</h6>
                                    </th>
                                </thead>
                                <thead>
                                    <th class="pt-0"></th>
                                    <th class="pt-0">7 Days</th>
                                    <th class="pt-0">14 Days</th>
                                    <th class="pt-0">21 Days</th>
                                    <th class="pt-0">28 Days</th>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <span class="font-bold">Total sold</span>
                                        </td>
                                        <td>
                                            <span>{{ round($itemInsights['last7DaysTotal'], 3) }}</span>
                                        </td>
                                        <td>
                                            <span>{{ round($itemInsights['last14DaysTotal'], 3) }}</span>
                                        </td>
                                        <td>
                                            <span>{{ round($itemInsights['last21DaysTotal'], 3) }}</span>
                                        </td>
                                        <td>
                                            <span>{{ round($itemInsights['last28DaysTotal'], 3) }}</span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <span class="font-bold">Average</span>
                                        </td>
                                        <td>
                                            <span>{{ round($itemInsights['last7DaysDailyAverage'], 3) }}</span>
                                        </td>
                                        <td>
                                            <span>{{ round($itemInsights['last14DaysDailyAverage'], 3) }}</span>
                                        </td>
                                        <td>
                                            <span>{{ round($itemInsights['last21DaysDailyAverage'], 3) }}</span>
                                        </td>
                                        <td>
                                            <span>{{ round($itemInsights['last28DaysDailyAverage'], 3) }}</span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card card-custom mb-8">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label">
                        Item Sizes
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
                                    <th class="pt-0">Size Name</th>
                                    <th class="pt-0 text-center">Quantity</th>
                                </thead>
                                <tbody>
                                    @foreach ($itemSizes as $itemSize)
                                        <tr>
                                            <td>
                                                <span>{{ $itemSize->name }}</span>
                                            </td>
                                            <td class="text-center">
                                                <span>{{ $itemSize->quantity }}</span>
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

        <div class="card card-custom mb-8">
            <div class="card-header flex-wrap">
                <div class="card-title">
                    <h3 class="card-label">
                        Expiry Watcher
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
                                    <th class="pt-0">Lot Number</th>
                                    <th class="pt-0 text-center">Expiration Date</th>
                                </thead>
                                <tbody>
                                    @foreach ($expiryWatchers as $expiryWatcher)
                                        <tr>
                                            <td>
                                                <span>{{ $expiryWatcher->quantity }}</span>
                                            </td>
                                            <td>
                                                <span>{{ $expiryWatcher->lot_number }}</span>
                                            </td>
                                            <td class="text-center">
                                                <span>{{ date('F j, Y', strtotime($expiryWatcher->expiration_at)) }}</span>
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
    </div>
@endif
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            $('#item').select2({
                placeholder: 'Select an item.',
                width: 'resolve',
                dropdownAutoWidth: true,
            });
        });

        $('#item').on('change', function(e) {
            @this.set('selectedItem', e.target.value);
        });

        $('#selectedSize').on('change', function(e) {
            @this.addSelectedSize(e.target.value);
            $('#selectedSize').val('');
        });
    </script>
@endpush
