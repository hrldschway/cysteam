<div class="col-md-12">
    <div class="dataTables_wrapper dt-bootstrap4 no-footer">
        <div class="row">
            <div class="col-md-6">
                <div class="card card-custom gutter-b example example-compact">
                    <div class="card-header">
                        <h3 class="card-title">
                            Source Inventory
                        </h3>
                    </div>
                    <div class="card-body">
                        <table
                            class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                            <tbody>
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Item Name:</span>
                                    </td>
                                    <td>
                                        @if ($inventory->item)
                                            <a href="{{ route('items.show', $inventory->item->id) }}">
                                                {{ $inventory->item->name }}
                                            </a>
                                        @endif
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Brand:</span>
                                    </td>
                                    <td>
                                        @if ($inventory->brand)
                                            <a href="{{ route('brands.show', $inventory->brand->id) }}">
                                                {{ $inventory->brand->name }}
                                            </a>
                                        @endif
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> User:</span>
                                    </td>
                                    <td>
                                        @if ($inventory->user)
                                            <a href="{{ route('users.show', $inventory->user->id) }}">
                                                {{ $inventory->user->name }}
                                            </a>
                                        @endif
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Quantity:</span>
                                    </td>
                                    <td class="text-right">
                                        {{ number_format($inventory->quantity, 2) }}
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Cost:</span>
                                    </td>
                                    <td class="text-right">
                                        @money($inventory->purchase_price ?? 0, 'PHP')
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Warehouse:</span>
                                    </td>
                                    <td>
                                        @if ($inventory->warehouse)
                                            <a href="{{ route('warehouses.show', $inventory->warehouse->id) }}"
                                                class="btn-link">
                                                {{ $inventory->warehouse->name }}
                                            </a>
                                        @else
                                            No warehouse attached.
                                        @endif
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Lot Number:</span>
                                    </td>
                                    <td>
                                        {{ $inventory->lot_number ?? 'No lot number.' }}
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Expiration Date:</span>
                                    </td>
                                    <td>
                                        @if ($inventory->expiration_at)
                                            {{ Carbon\Carbon::parse($inventory->expiration_at)->diffForHumans() }}
                                        @else
                                            No expiration date specified.
                                        @endif
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Purchase Date:</span>
                                    </td>
                                    <td>
                                        <div class="form-control border-0">
                                            @if ($inventory->purchase_date)
                                                {{ Carbon\Carbon::parse($inventory->purchase_date)->diffForHumans() }}
                                            @else
                                                No purchase date specified.
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card card-custom gutter-b example example-compact">
                    <div class="card-header">
                        <h3 class="card-title">
                            Split Inventory
                        </h3>
                        <div class="card-toolbar">
                            <button wire:click="saveSplitInventory" wire:loading.attr="disabled"
                                wire:target="saveSplitInventory" class="btn btn-primary font-weight-bolder">
                                <div wire:loading.remove wire:target="saveSplitInventory">
                                    <i class="icon-xl la la-save"></i> Save
                                </div>
                                <div wire:loading wire:target="saveSplitInventory">
                                    <i class="icon-xl la la-save"></i> Saving
                                </div>
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <table
                            class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline text-left border-bottom">
                            <tbody>
                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Item Name:</span>
                                    </td>
                                    <td>
                                        @if ($inventory->item)
                                            <a href="{{ route('items.show', $inventory->item->id) }}">
                                                {{ $inventory->item->name }}
                                            </a>
                                        @endif
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Brand:</span>
                                    </td>
                                    <td>
                                        @if ($inventory->brand)
                                            <a href="{{ route('brands.show', $inventory->brand->id) }}">
                                                {{ $inventory->brand->name }}
                                            </a>
                                        @endif
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> User:</span>
                                    </td>
                                    <td>
                                        @if ($inventory->user)
                                            <a href="{{ route('users.show', $inventory->user->id) }}">
                                                {{ $inventory->user->name }}
                                            </a>
                                        @endif
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Quantity:</span>
                                    </td>
                                    <td>
                                        <input wire:model.debounce.1000ms="quantity" type="text" name="quantity"
                                            class="form-control text-right @error('quantity') is-invalid @enderror"
                                            placeholder="Quantity">
                                        <small id="passwordHelpBlock" class="form-text text-muted">
                                            Remaining Quantity:
                                            @if (object_get($inventory, 'quantity', 0) > (floatval($quantity) ?? 0))
                                                {{ number_format(object_get($inventory, 'quantity', 0) - (floatval($quantity) ?? 0), 2) }}
                                            @else
                                                0.00
                                            @endif
                                        </small>
                                        @error('quantity')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Cost:</span>
                                    </td>
                                    <td>
                                        <input wire:model="cost" type="text" name="cost"
                                            class="form-control text-right @error('cost') is-invalid @enderror"
                                            placeholder="Cost" autofocus>
                                        @error('cost')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Warehouse:</span>
                                    </td>
                                    <td>
                                        <div wire:ignore>
                                            <select wire:model="warehouse_id" id="inventory-warehouse"
                                                name="warehouse_id"
                                                class="form-control @error('warehouse_id') is-invalid @enderror">
                                            </select>
                                        </div>

                                        @error('warehouse_id')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Lot Number:</span>
                                    </td>
                                    <td>
                                        <input wire:model="lot_number" type="text" name="lot_number"
                                            class="form-control text-right @error('lot_number') is-invalid @enderror"
                                            placeholder="Lot Number">
                                        @error('lot_number')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Expiration Date:</span>
                                    </td>
                                    <td>
                                        <div class="input-group date">
                                            <input wire:model="expiration_at" type="text"
                                                id="datepicker-expiration-date"
                                                class="form-control datepicker
                                                @error('date') is-invalid @enderror"
                                                onchange="this.dispatchEvent(new InputEvent('input'))" name="date"
                                                placeholder="Expiration date.">

                                            <div class="input-group-append">
                                                <span class="input-group-text">
                                                    <i class="la la-calendar-check-o"></i>
                                                </span>
                                            </div>
                                        </div>
                                        @error('expiration_at')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </td>
                                </tr>

                                <tr>
                                    <td style="width: 25%;">
                                        <span class="text-muted"> Purchase Date:</span>
                                    </td>
                                    <td>
                                        <div class="input-group date">
                                            <input wire:model="purchase_date" type="text"
                                                id="datepicker-purchase-date"
                                                class="form-control datepicker
                                                @error('date') is-invalid @enderror"
                                                autocomplete="off"
                                                onchange="this.dispatchEvent(new InputEvent('input'))" name="date"
                                                placeholder="Purchase date.">

                                            <div class="input-group-append">
                                                <span class="input-group-text">
                                                    <i class="la la-calendar-check-o"></i>
                                                </span>
                                            </div>
                                        </div>
                                        @error('purchase_date')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            renderWarehouseSelect();
            renderDatePickers();

            window.addEventListener('render-warehouse-select', event => {
                renderWarehouseSelect();
            });

            $('#inventory-warehouse').on('change', function(e) {
                @this.set('warehouse_id', e.target.value);
            });

            $('#datepicker-purchase-date').on('change', function(e) {
                @this.set('purchase_date', e.target.value);
            });

            $('#datepicker-expiration-date').on('change', function(e) {
                @this.set('expiration_at', e.target.value);
            });
        });

        function renderWarehouseSelect() {
            $('#inventory-warehouse').html('').select2({
                placeholder: 'Select Warehouse.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('inventories.warehouses') }}",
                    data: function(params) {
                        var query = {
                            search: params.term,
                            page: params.page || 1
                        }
                        return query;
                    },
                    processResults: function(data) {
                        return {
                            results: data.results,
                            pagination: {
                                more: data.hasMorePages,
                            },
                        };
                    }
                },
            });

            if (@this.warehouse_id) {
                var $newOption = $("<option selected='selected'></option>")
                    .val(@this.warehouse_id)
                    .text(@this.warehouseText);
                $("#inventory-warehouse").append($newOption).trigger('change');
            }
        }

        function renderDatePickers() {
            const arrows = {
                leftArrow: '<i class="la la-angle-left"></i>',
                rightArrow: '<i class="la la-angle-right"></i>'
            }

            $('#datepicker-expiration-date').datepicker({
                clearBtn: true,
                todayHighlight: true,
                orientation: "top left",
                templates: arrows
            });

            $('#datepicker-purchase-date').datepicker({
                clearBtn: true,
                todayHighlight: true,
                orientation: "top left",
                templates: arrows
            });
        }
    </script>
@endpush
