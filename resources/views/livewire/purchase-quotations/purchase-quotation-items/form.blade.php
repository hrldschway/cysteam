<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                {{ $purchaseQuotationItem->id ? 'Update' : 'Create' }}
                Purchase Quotation Item
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">
                Item
            </label>

            <div wire:ignore class="d-flex">
                <select wire:model.lazy="purchaseQuotationItem.item_id" id="item-select"
                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                </select>
            </div>

            @error('purchaseQuotationItem.item_id') <span class="text-red-500">{{ $message }}</span> @enderror
        </div>

        @if($purchaseQuotationItem->item_id)
            <div class="mb-4">
                <label for="exampleFormControlInput1"
                    class="block text-gray-700 text-sm font-bold mb-2">Size</label>

                <div wire:ignore>
                    <select id="size-select"
                        class="form-control @error('purchaseQuotationItem.size_id') is-invalid @enderror">
                        <option value="0">
                            Piece
                        </option>
                    </select>
                </div>

                @error('purchaseQuotationItem.size_id') 
                    <span class="text-red-500">{{ $message }}</span>
                @enderror
            </div>
        @endif

        <div class="mb-4">
            <label for="exampleFormControlInput1"
                class="block text-gray-700 text-sm font-bold mb-2">Quantity</label>

            <input wire:model.lazy="purchaseQuotationItem.quantity" type="text" placeholder="Enter quantity"
                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">

            @error('purchaseQuotationItem.quantity') <span class="text-red-500">{{ $message }}</span>@enderror
        </div>

        <div class="mb-4">
            <label for="exampleFormControlInput1"
                class="block text-gray-700 text-sm font-bold mb-2">Unit Price</label>

            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">
                        ₱
                    </span>
                </div>
                <input id="unit_price" type="text"
                    class="form-control @error('purchaseQuotationItem.unit_price') is-invalid @enderror text-right"
                    wire:model.lazy="purchaseQuotationItem.unit_price" type="text" placeholder="Enter unit price">
            </div>

            @error('purchaseQuotationItem.unit_price') 
                <span class="text-red-500">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-4">
            <label for="exampleFormControlInput1"
                class="block text-gray-700 text-sm font-bold mb-2">Amount</label>

            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">
                        ₱
                    </span>
                </div>
                <input id="amount" type="text"
                    class="form-control @error('purchaseQuotationItem.amount') is-invalid @enderror text-right"
                    wire:model.lazy="purchaseQuotationItem.amount" type="text" placeholder="Enter amount">
            </div>

            @error('purchaseQuotationItem.amount') 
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
        renderItemsSelect();

        window.addEventListener('render-item-size-select', event => {
            renderSizesSelect();
        });

        function renderItemsSelect() {
            $('#item-select').select2({
                placeholder: 'Select a item.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: @this.supplierItemRoute,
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
                @this.set('purchaseQuotationItem.item_id', e.target.value);
            });

            if(@this.purchaseQuotationItem.item_id) {
                var $newOption = $("<option selected='selected'></option>")
                    .val(@this.purchaseQuotationItem.item_id)
                    .text(@this.itemName);
                $("#item-select").append($newOption).trigger('change');
            }
        }

        function renderSizesSelect() {
            $('#size-select').select2({
                placeholder: 'Select size',
                width: '100%',
                ajax: {
                    url: @this.sizeRoute,
                    data: function(params) {
                        const query = {
                            search: params.term,
                            page: params.page || 1
                        }
                        return query;
                    },
                    processResults: function(data) {
                        return {
                            results: data.results,
                            pagination: {
                                more: data.hasMorePages
                            }
                        }
                    }
                }
            });

            $('#size-select').on('change', function(e) {
                @this.set('purchaseQuotationItem.size_id', e.target.value);
            });
            
            if(@this.purchaseQuotationItem.size_id) {
                var $newOption = $("<option selected='selected'></option>")
                    .val(@this.purchaseQuotationItem.size_id)
                    .text(@this.sizeName);
                $("#size-select").append($newOption).trigger('change');
            }
        }
    });
</script>
