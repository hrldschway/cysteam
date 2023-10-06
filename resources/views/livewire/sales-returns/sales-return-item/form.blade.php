<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                @if ($salesReturn->id)
                    Update
                @else
                    Create
                @endif 
                Bad Order
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="col-md-12 px-0 d-flex">
            <div class="col-md-6 pr-4 pl-0">
                <div class="mb-3 d-flex">
                    <label for="exampleFormControlInput1"
                        class="block text-gray-700 text-sm font-bold mb-0 mr-3">Customer:</label>
                        
                    <span class="font-weight-bold">
                        <a href="{{ route('customers.show', $salesReturn->customer_id) }}" target="_blank">
                            {{ $salesReturn->customer->name }}
                        </a>
                    </span>
                </div>
                @if($salesReturnItemId)
                    <div class="mb-3 d-flex">
                        <label for="exampleFormControlInput1"
                            class="block text-gray-700 text-sm font-bold mb-0 mr-3">Item:</label>
                            
                        <span class="font-weight-bold">
                            <a href="{{ route('items.show', $salesReturnItem->item_id) }}" target="_blank">
                                {{ $salesReturnItem->item->name }}
                            </a>
                        </span>
                    </div>
                @endif
        
                @if(!$salesReturnItemId)
                    <div class="mb-3">
                        <label for="exampleFormControlInput1"
                            class="block text-gray-700 text-sm font-bold mb-1">Supplier</label>
                        <div wire:ignore>
                            <select wire:model.lazy="selectedSupplier" id="supplier-select"
                                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                            </select>
                        </div>
                        @error('selectedSupplier')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="exampleFormControlInput1"
                            class="block text-gray-700 text-sm font-bold mb-1">Category</label>
                        <div wire:ignore>
                            <select wire:model.lazy="selectedCategory" id="category-select"
                                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                            </select>
                        </div>
                        @error('selectedCategory')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label for="exampleFormControlInput1"
                            class="block text-gray-700 text-sm font-bold mb-1">Item</label>
                        <div wire:ignore>
                            <select wire:model.lazy="selectedItem" id="item-select"
                                class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                            </select>
                        </div>
                        @error('selectedItem')
                            <span class="text-red-500">{{ $message }}</span>
                        @enderror
                    </div>
                @endif
                <div class="w-100 d-flex justify-content-between mb-2">
                    <span class="text-dark-75">Price :</span>
                    <span class="text-dark-75">@money($price, 'PHP')</span>
                </div>
                <div class="w-100 d-flex justify-content-between mb-2">
                    <span class="text-dark-75">Price with TAX :</span>
                    <span class="text-dark-75">@money($priceWithTax, 'PHP')</span>
                </div>
            </div>
            <div style="border-right: 1px solid #ddd"></div>
            <div class="col-md-6 pr-0 pl-4">
                <div class="w-100 d-flex justify-content-between mb-2">
                    <span class="text-dark-75">
                        Discount @if($isPercentage) Rate @endif:
                    </span>
                    <span class="text-dark-75">
                        @if($isPercentage)
                            {{ $discount }}%
                        @else
                            @money($discount ?? 0, 'PHP')
                        @endif    
                    </span>
                </div>
                <div class="w-100 d-flex justify-content-between mb-2">
                    <span class="text-dark-75">Discount Price :</span>
                    <span class="text-dark-75">@money($discountedPrice ?? 0, 'PHP')</span>
                </div>

                @if($selectedItem)
                    <div class="col-md-12 px-0">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th row="50%">Size Name</th>
                                        <th class="text-right">Total Quantity</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($selectedSizes as $selectedSize)
                                        <tr class="item-wrapper" style="border-bottom: 0">
                                            <td class="align-middle">
                                                <div class="d-inline-flex flex-column">
                                                    <span>
                                                        {{ object_get(App\Models\Size::find($selectedSize['id']), 'name', null) }}
                                                    </span>
                                                </div>
                                            </td>
                                            <td class="text-right align-middle">
                                                <a wire:click="decreaseSelectedSize({{ $selectedSize['id'] }})" class="btn btn-xs btn-light-success btn-icon mr-2" data-element="button" data-item="1">
                                                    <div wire:loading wire:target="decreaseSelectedSize({{ $selectedSize['id'] }})">
                                                        <i class="spinner-border spinner-border-sm"></i>
                                                    </div>
                                                    <div wire:loading.remove wire:target="decreaseSelectedSize({{ $selectedSize['id'] }})">
                                                        <i class="ki ki-minus icon-xs"></i>
                                                    </div>
                                                </a>
                                                <span class="mr-2 font-weight-bolder">
                                                    <input wire:change="manualSelectedSize($event.target.value, {{ $selectedSize['id'] }})"
                                                        wire:model="selectedSizes.{{ $selectedSize['id'] }}.total"
                                                        type="text" style="width: 30px;" class="text-center"
                                                        data-element="input">
                                                </span>
                                                <a wire:click="increaseSelectedSize({{ $selectedSize['id'] }})"
                                                    class="btn btn-xs btn-light-success btn-icon"
                                                    data-element="button" data-item="1">
                                                    <div wire:loading wire:target="increaseSelectedSize({{ $selectedSize['id'] }})">
                                                        <i class="spinner-border spinner-border-sm"></i>
                                                    </div>
                                                    <div wire:loading.remove wire:target="increaseSelectedSize({{ $selectedSize['id'] }})">
                                                        <i class="ki ki-plus icon-xs"></i>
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
                                        <td class="text-right align-middle">
                                            <a wire:click="decreaseSelectedSize('piece')" class="btn btn-xs btn-light-success btn-icon mr-2" data-element="button" data-item="1">
                                                <div wire:loading wire:target="decreaseSelectedSize('piece')">
                                                    <i class="spinner-border spinner-border-sm"></i>
                                                </div>
                                                <div wire:loading.remove wire:target="decreaseSelectedSize('piece')">
                                                    <i class="ki ki-minus icon-xs"></i>
                                                </div>
                                            </a>
                                            <span class="mr-2 font-weight-bolder">
                                                <input wire:change="manualSelectedSize($event.target.value, 'piece')"
                                                    wire:model="quantityByPiece"
                                                    type="text" style="width: 30px;" class="text-center"
                                                    data-element="input">
                                            </span>
                                            <a wire:click="increaseSelectedSize('piece')"
                                                class="btn btn-xs btn-light-success btn-icon"
                                                data-element="button" data-item="1">
                                                <div wire:loading wire:target="increaseSelectedSize('piece')">
                                                    <i class="spinner-border spinner-border-sm"></i>
                                                </div>
                                                <div wire:loading.remove wire:target="increaseSelectedSize('piece')">
                                                    <i class="ki ki-plus icon-xs"></i>
                                                </div>
                                            </a>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
                <div class="mb-8">
                    <div class="w-100 d-flex justify-content-between">
                        <span class="text-dark-75">Total Quantity :</span>
                        <span class="text-dark-75">{{ formattedNumber($totalQuantity, 3) }}</span>
                    </div>
                    <div class="mt-4">
                        <label class="block text-gray-700 text-sm font-bold mb-1">
                            Cost:
                        </label>
            
                        <input wire:model.lazy="cost" type="text" placeholder="Enter cost"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                        
                        @error('cost')
                            <span class="text-red-500">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>
                    @if($errorMessage)
                        <span class="text-red-500 font-weight-bold">
                            {{ $errorMessage }}
                        </span>
                    @endif
                </div>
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
                <button wire:click.prevent="save" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" wire:loading.attr="disabled" wire:target="save"  @if($totalQuantity <= 0 || $this->errorMessage) disabled style="cursor: not-allowed" @endif>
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
        renderSuppliersSelect();
        renderCategoriesSelect();
        renderItemsSelect();
        
        function renderSuppliersSelect() {
            $('#supplier-select').select2({
                placeholder: 'Select a supplier.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('salesReturns.suppliers', $salesReturn->id) }}",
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

            $('#supplier-select').on('change', function(e) {
                @this.set('selectedSupplier', e.target.value);
            });
        }

        function renderCategoriesSelect() {
            $('#category-select').select2({
                placeholder: 'Select a category.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('salesReturns.categories', [$salesReturn->id]) }}",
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

            $('#category-select').on('change', function(e) {
                @this.set('selectedSupplier', e.target.value);
            });
        }

        function renderItemsSelect() {
            $('#item-select').select2({
                placeholder: 'Select an item.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('salesReturns.items', [$salesReturn->id]) }}",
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
                @this.set('selectedItem', e.target.value);
            });
        }
    });
</script>
