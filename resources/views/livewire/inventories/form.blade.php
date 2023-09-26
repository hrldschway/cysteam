<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Create Inventory
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="mb-4">
            <label for="exampleFormControlInput1" class="block text-gray-700 text-sm font-bold mb-2">
                Items
            </label>
            <div wire:ignore>
                <select wire:model.lazy="itemId" id="item-select"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                </select>
            </div>
            @error('itemId')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Cost
            </label>

            <input wire:model.lazy="purchasePrice" type="number" placeholder="Enter cost"
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

            @error('purchasePrice')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Quantity
            </label>

            <input wire:model.lazy="quantity" type="number" placeholder="Enter quantity"
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

            @error('quantity')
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
                <select wire:model.lazy="warehouseId" id="warehouse-select"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                </select>
            </div>
            @error('warehouseId')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="mb-4">
            <label for="exampleFormControlInput1" class="block text-gray-700 text-sm font-bold mb-2">
                Purchase Date
            </label>

            <div wire:ignore class="input-group date">
                <input wire:model="purchaseDate" id="purchase-datepicker" type="text"
                    class="form-control datepicker field" name="date" readonly placeholder="Select date" />
                <div class="input-group-append">
                    <span class="input-group-text">
                        <i class="la la-calendar-check-o"></i>
                    </span>
                </div>
            </div>
            @error('purchaseDate')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Lot Number
            </label>

            <div class="d-flex flex-col">
                <input wire:model.lazy="lotNumber" type="text" placeholder="Enter lot number"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md mb-1">
                <small class="italic text-muted">
                    Input the Lot Number or Batch Number.
                </small>
            </div>

            @error('lotNumber')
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
                <input wire:model="expirationAt" id="expiration-datepicker" type="text"
                    class="form-control datepicker field" name="date" readonly placeholder="Select date" />
                <div class="input-group-append">
                    <span class="input-group-text">
                        <i class="la la-calendar-check-o"></i>
                    </span>
                </div>
            </div>
            @error('expirationAt')
                <span class="text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="bg-white-50 flex justify-end">
            <span class="flex w-full rounded-md mt-0 w-auto">
                <button wire:click="$emit('closeModal')" type="button"
                    class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                    Close
                </button>
            </span>

            <span class="flex w-full rounded-md ml-3 w-auto">
                <button wire:click.prevent="create"
                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
                    wire:loading.attr="disabled" wire:target="create">
                    <div class="d-flex align-items-center">
                        <span wire:loading wire:target="create" class="spinner-border spinner-border-sm mr-2"
                            role="status" aria-hidden="true"></span>
                        <span wire:loading wire:target="create">Creating...</span>
                    </div>
                    <span wire:loading.remove wire:target="create">Create</span>
                </button>
            </span>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        renderItemsSelect();
        renderWarehouseSelect();
        renderPurchaseDatepicker();
        renderExpirationDatepicker();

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
                @this.set('itemId', e.target.value);
            });

            if (@this.itemLabel) {
                var $newOption = $("<option selected='selected'></option>")
                    .val(@this.itemId)
                    .text(@this.itemLabel);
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
                @this.set('warehouseId', e.target.value);
            });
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
                    width: "150px",
                    autoclose: true
                });
            });

            $('#purchase-datepicker').on('change', function(e) {
                @this.set('purchaseDate', e.target.value);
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
                @this.set('expirationAt', e.target.value);
            });
        }
    });
</script>
