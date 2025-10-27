<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                @if ($inventory->id)
                    Update
                @else
                    Create
                @endif
                Inventory
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="mb-4">
            <label for="exampleFormControlInput1" class="block text-gray-700 text-sm font-bold mb-2">
                Items
            </label>
            <div wire:ignore>
                <select wire:model.lazy="item.id" id="item-select" @if ($item->id) disabled @endif
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                </select>
            </div>
            @error('item.id')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Purchase Price (per unit)
            </label>

            <input wire:model.lazy="inventory.purchase_price" type="number" placeholder="Enter purchase price"
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md text-right">

            @error('inventory.purchase_price')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Quantity
            </label>

            <input wire:model.lazy="inventory.quantity" type="number" placeholder="Enter inventory." @if ($inventory->id) disabled @endif
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md text-right">

            @error('inventory.quantity')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="mb-4">
            <label for="exampleFormControlInput1" class="block text-gray-700 text-sm font-bold mb-2">
                Warehouse
            </label>
            <div wire:ignore>
                <select wire:model.lazy="inventory.warehouse_id" id="warehouse-select"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                </select>
            </div>
            @error('inventory.warehouse_id')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="mb-4">
            <label for="exampleFormControlInput1"
                class="block text-gray-700 text-sm font-bold mb-2">Purchase Date</label>

            <div wire:ignore class="input-group date">
                <input wire:model="inventory.purchase_date" id="purchase-datepicker" type="text" class="form-control datepicker field"
                    name="date" readonly placeholder="Select date" />
                <div class="input-group-append">
                    <span class="input-group-text">
                        <i class="la la-calendar-check-o"></i>
                    </span>
                </div>
            </div>
            @error('inventory.purchase_date')
                <span class="text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Lot Number
            </label>

            <div class="d-flex flex-col">
                <input wire:model.lazy="inventory.lot_number" type="text" placeholder="Enter lot number"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md mb-1">
                <small class="italic text-muted">
                    Input the Lot Number or Batch Number.
                </small>
            </div>

            @error('inventory.lot_number')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="mb-8">
            <label for="exampleFormControlInput1" class="block text-gray-700 text-sm font-bold mb-2">
                Expiration Date
            </label>

            <div wire:ignore class="input-group date">
                <input wire:model="inventory.expiration_at" id="expiration-datepicker" type="text"
                    class="form-control datepicker field" name="date" readonly placeholder="Select date" />
                <div class="input-group-append">
                    <span class="input-group-text">
                        <i class="la la-calendar-check-o"></i>
                    </span>
                </div>
            </div>
            @error('inventory.expiration_at')
                <span class="text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="bg-white-50 flex justify-end">
            <span class="flex rounded-md mt-0 w-auto">
                <button wire:click="$emit('closeModal')" type="button"
                    class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                    Close
                </button>
            </span>

            <span class="flex rounded-md ml-3 w-auto">
                <button wire:click.prevent="save"
                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
                    wire:loading.attr="disabled" wire:target="save">
                    <div class="d-flex align-items-center">
                        <span wire:loading wire:target="save" class="spinner-border spinner-border-sm mr-2"
                            role="status" aria-hidden="true"></span>
                        <span wire:loading wire:target="save">Saving...</span>
                    </div>
                    <span wire:loading.remove wire:target="save">Save</span>
                </button>
            </span>
        </div>
    </div>

    <style>
        /* Prevent mouse wheel from changing number input values */
        input[type=number]::-webkit-outer-spin-button,
        input[type=number]::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        input[type=number]:focus {
            outline: none;
        }

        input[type=number] {
            -moz-appearance: textfield; /* Firefox */
        }

        /* Disable scroll changing value */
        input[type=number]:focus {
            wheel-event: none;
        }
    </style>
</div>

<script>
    $(document).ready(function() {
        renderItemsSelect();
        renderWarehouseSelect();
        renderPurchaseDatepicker();
        renderExpirationDatepicker();

        document.addEventListener('wheel', function(event) {
            if (document.activeElement.type === 'number') {
                document.activeElement.blur();
            }
        }, { passive: true });

        function renderItemsSelect() {
            $('#item-select').select2({
                placeholder: 'Select an item.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('inventories.items') }}",
                    data: function(params) {
                        var query = {
                            search: params.term,
                            page: params.page || 1,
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

            $('#item-select').on('change', function(e) {
                @this.set('item.id', e.target.value);
            });

            if (@this.item) {
                var $newOption = $("<option selected='selected'></option>")
                    .val('{{ $item->id }}')
                    .text("{{ Str::upper($itemName) }}");
                $("#item-select").append($newOption).trigger('change');
            }
        }

        function renderWarehouseSelect() {
            $('#warehouse-select').select2({
                placeholder: 'Select a warehouse.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('inventories.warehouses') }}",
                    data: function(params) {
                        var query = {
                            search: params.term,
                            page: params.page || 1,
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

            $('#warehouse-select').on('change', function(e) {
                @this.set('inventory.warehouse_id', e.target.value);
            });

            if (@this.inventory.warehouse_id) {
                var $newOption = $("<option selected='selected'></option>")
                    .val('{{ $inventory->warehouse_id }}')
                    .text("{{ Str::upper($warehouseName) }}");
                $("#warehouse-select").append($newOption).trigger('change');
            }
        }

        function renderPurchaseDatepicker() {
            var arrows;
            arrows = {
                leftArrow: '<i class="la la-angle-left"></i>',
                rightArrow: '<i class="la la-angle-right"></i>'
            }
            $(function() {
                $('.datepicker').datepicker({
                    todayHighlight: true,
                    orientation: "top left",
                    templates: arrows,
                    width: "150px"
                });
            });

            $('#purchase-datepicker').on('change', function(e) {
                @this.set('inventory.purchase_date', e.target.value);
            });
        }

        function renderExpirationDatepicker() {
            var arrows;
            arrows = {
                leftArrow: '<i class="la la-angle-left"></i>',
                rightArrow: '<i class="la la-angle-right"></i>'
            }
            $(function() {
                $('.datepicker').datepicker({
                    todayHighlight: true,
                    orientation: "top left",
                    templates: arrows,
                    width: "150px",
                    autoclose: true
                });
            });

            $('#expiration-datepicker').on('change', function(e) {
                @this.set('inventory.expiration_at', e.target.value);
            });
        }
    });
</script>
