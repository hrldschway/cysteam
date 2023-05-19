<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                @if ($salespersonItem->id)
                    Update
                @else
                    Add
                @endif 
                Salesperson Item
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="bg-white mb-5">
            <div class="mb-3">
                <label class="block text-gray-700 text-sm font-bold mb-1">
                    Item
                </label>
                <div wire:ignore class="flex items-center">
                    @if ($salespersonItem->id)
                        <input readonly value="{{ $salespersonItem->item->name }}"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                    @else
                        <select wire:model.lazy="item_id" id="item-select"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                        </select>
                    @endif
                </div>
                @error('item_id') <span class="text-red-500">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="bg-white mb-5">
            <div class="mb-3">
                <label class="block text-gray-700 text-sm font-bold mb-1">
                    Customer Category
                </label>
                <div wire:ignore class="flex items-center">
                    <select wire:model.lazy="salesperson_customer_category_id" id="category-select"
                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                    </select>
                </div>
                @error('salesperson_customer_category_id') <span class="text-red-500">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="mb-8">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Price:
            </label>

            <input wire:model.lazy="salespersonItem.price" type="number" placeholder="Enter price"
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

            <div class="d-flex flex-col">
                @if($itemPrice !== 0)
                    <span class="text-muted text-sm font-italic mt-1">
                        Item original price <span class="text-primary">@money($itemPrice, 'PHP')</span>
                    </span>
                @endif
                @error('salespersonItem.price')
                    <span class="text-red-500">
                        {{ $message }}
                    </span>
                @enderror
            </div>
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
        renderItemSelect();
        renderCategorySelect();

        function renderItemSelect()
        {
            $('#item-select').select2({
                placeholder: 'Select an item.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('salespersons.items') }}",
                    data: function (params) {
                        var query = {
                            search: params.term,
                            page: params.page || 1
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
                @this.set('item_id', e.target.value);
            });

            if(@this.item_id) {
                var $newOption = $("<option selected='selected'></option>")
                    .val(@this.item_id)
                    .text(@this.selectedItem);
                $("#item-select").append($newOption).trigger('change');
            }
        }

        function renderCategorySelect()
        {
            $('#category-select').select2({
                placeholder: 'Select customer category.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('salespersons.customerCategories') }}",
                    data: function (params) {
                        var query = {
                            search: params.term,
                            page: params.page || 1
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

            $('#category-select').on('change', function(e) {
                @this.set('salesperson_customer_category_id', e.target.value);
            });

            if(@this.salesperson_customer_category_id) {
                var $newOption = $("<option selected='selected'></option>")
                    .val(@this.salesperson_customer_category_id)
                    .text(@this.selectedCustomerCategory);
                $("#category-select").append($newOption).trigger('change');
            }
        }
    });
</script>
