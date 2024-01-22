<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                Create Inventory Adjustment
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="mb-4">
            <label for="exampleFormControlInput1" class="block text-gray-700 text-sm font-bold mb-2">
                Date
            </label>

            <div wire:ignore class="input-group date">
                <input wire:model="inventoryAdjustment.date" id="inventory-adjustment-datepicker" type="text"
                    class="form-control datepicker field" name="date" readonly placeholder="Select date" />
                <div class="input-group-append">
                    <span class="input-group-text">
                        <i class="la la-calendar-check-o"></i>
                    </span>
                </div>
            </div>
            @error('inventoryAdjustment.date')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="mb-4">
            <label for="exampleFormControlInput1"
                class="block text-gray-700 text-sm font-bold mb-2">Item</label>
            <div wire:ignore>
                <select wire:model.lazy="inventoryAdjustment.item_id" id="item-select"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                </select>
            </div>
            @error('inventoryAdjustment.item_id')
                <span class="text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Adjustment Type
            </label>
            <div wire:ignore>
                <select wire:model.lazy="inventoryAdjustment.adjustment_type" id="adjustment-type-select"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                    <option value=""></option>
                    @foreach ($adjustmentTypes as $adjustmentType)
                        <option value="{{ $adjustmentType }}">
                            {{ str_replace('_', ' ', App\Enums\AdjustmentType::getKey($adjustmentType)) }} -
                            ({{ ucwords($adjustmentType) }})
                        </option>
                    @endforeach
                </select>
            </div>
            @error('inventoryAdjustment.adjustment_type')
                <span class="text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Transaction Type
            </label>

            <div wire:ignore>
                <select wire:model.lazy="inventoryAdjustment.transaction_type" id="transaction-type-select"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

                    <option value=""></option>
                    @foreach ($transactionTypes as $transactionType)
                        <option value="{{ $transactionType }}">
                            {{ str_replace('_', ' ', App\Enums\TransactionType::getKey($transactionType)) }} -
                            ({{ ucwords($transactionType) }})
                        </option>
                    @endforeach
                </select>
            </div>
            @error('inventoryAdjustment.transaction_type')
                <span class="text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Quantity
            </label>

            <input wire:model.lazy="inventoryAdjustment.quantity" type="text" placeholder="Enter quantity"
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
            
            @error('inventoryAdjustment.quantity')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="mb-4">
            <label for="exampleFormControlInput1"
                class="block text-gray-700 text-sm font-bold mb-2">Reason</label>
            <textarea wire:model.lazy="inventoryAdjustment.reason" class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md"
                id="exampleFormControlInput1" placeholder="Enter reason"></textarea>
            @error('inventoryAdjustment.reason') <span class="text-red-500">{{ $message }}</span>@enderror
        </div>

        <div class="d-flex mb-8">
            <label class="checkbox checkbox-square">
                <input wire:model="inventoryAdjustment.is_subtracted" type="checkbox" name="Checkboxes13_1">
                <span class="mr-2"></span>Check if deducted.</label>
        </div>

        <div class="bg-white-50 flex justify-end">
            <span class="flex w-full rounded-md mt-0 w-auto">
                <button wire:click="$emit('closeModal')" type="button"
                    class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                    Close
                </button>
            </span>

            <span class="flex w-full rounded-md ml-3 w-auto">
                <button wire:click.prevent="save" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" wire:loading.attr="disabled" wire:target="save">
                    <div class="d-flex align-items-center">
                        <span wire:loading wire:target="save" class="spinner-border spinner-border-sm mr-2" role="status" aria-hidden="true"></span>
                        <span wire:loading wire:target="save">Saving...</span>
                    </div>
                    <span wire:loading.remove wire:target="save">Save</span>
                </button>
            </span>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        renderInventoryAdjustmentDate();
        renderAdjustmentType();
        renderTransactionType();
        renderItemsSelect();

        function renderInventoryAdjustmentDate() {
            var arrows;
            arrows = {
                leftArrow: '<i class="la la-angle-left"></i>',
                rightArrow: '<i class="la la-angle-right"></i>'
            }
            $(function() {
                $('.datepicker').datepicker({
                    todayHighlight: true,
                    orientation: "bottom right",
                    templates: arrows,
                    width: "150px",
                    autoclose: true
                });
            });

            $('#inventory-adjustment-datepicker').on('change', function(e) {
                @this.set('inventoryAdjustment.date', e.target.value);
            });
        }

        function renderAdjustmentType() {
            $('#adjustment-type-select').select2({
                placeholder: 'Select Adjustment Type.',
                width: '100%',
                allowClear: true,
                dropdownAutoWidth: false,
            });

            $('#adjustment-type-select').on('change', function(e) {
                @this.set('inventoryAdjustment.adjustment_type', e.target.value);
            });
        }

        function renderTransactionType() {
            $('#transaction-type-select').select2({
                placeholder: 'Select Transaction Type.',
                width: '100%',
                allowClear: true,
                dropdownAutoWidth: false,
            });

            $('#transaction-type-select').on('change', function(e) {
                @this.set('inventoryAdjustment.transaction_type', e.target.value);
            });
        }

        function renderItemsSelect() {
            $('#item-select').select2({
                placeholder: 'Select an item.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('modifiers.items') }}",
                    data: function (params) {
                        var query = {
                            search: params.term,
                            page: params.page || 1,
                        }

                        return query;
                    },
                    processResults: function (data) {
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
                @this.set('inventoryAdjustment.item_id', e.target.value);
            });
        }
    });
</script>
