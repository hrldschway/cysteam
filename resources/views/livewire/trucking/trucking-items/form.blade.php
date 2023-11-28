<div class="card card-custom">
    <div class="card-header flex-wrap">
        <div class="card-title">
            <h3 class="card-label">
                @if ($truckingItemId)
                    Adjust Trucking Item
                @else
                    Add Trucking Item
                @endif
            </h3>
        </div>
    </div>

    <div class="card-body">
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-1">
                Trucking
            </label>
            <input readonly value="{{ $trucking->name }}" class="form-control">
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-1">
                Items
            </label>

            <div class="d-flex align-items-center flex-nowrap input-group">
                @if($truckingItemId)
                    <span class="form-control" data-title="{{ $truckingItem->item->name }} @if($truckingItem->item->brand) ({{ $truckingItem->item->brand->name }}) @endif" data-toggle="tooltip">
                       {{ $truckingItem->item->name }} @if($truckingItem->item->brand) ({{ $truckingItem->item->brand->name }}) @endif
                    </span>
                @else
                    <div wire:ignore class="w-100">
                        <select wire:model.lazy="selectedItem" id="item-select"
                            class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                        </select>
                    </div>
                @endif
            </div>

            @error('selectedItem')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-1">
                Select Sizes
            </label>

            <div class="d-flex">
                <select class="form-control" id="size-select">
                    <option value="" disabled selected
                        @if ($selectedItem || object_get($truckingItem, 'item_id', false)) disabled @endif>
                        Select a size.
                    </option>
                    @foreach ($sizes as $size)
                        <option value="{{ $size->id }}">
                            {{ ucwords(object_get($size, 'name', null)) }}
                        </option>
                    @endforeach
                </select>
            </div>

            @error('selectedSize')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>
        
        @if ($selectedItem)
            <div class="col-md-12 px-0 mb-4">
                @if ($selectedSizeMessage)
                    <div class="alert alert-danger alert-styled-left alert-dismissible">
                        <button type="button" class="close"
                            data-dismiss="alert"><span>&times;</span></button>
                        {{ $selectedSizeMessage }}
                    </div>
                @endif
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
                                            class="btn btn-xs btn-light-success btn-icon mr-2"
                                            data-element="button" data-item="1">
                                            <div wire:loading
                                                wire:target="decreaseSelectedSize({{ $selectedSize['id'] }})">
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
                                                wire:model="selectedSizes.{{ $selectedSize['id'] }}.total"
                                                type="text" style="width: 30px;" class="text-center"
                                                data-element="input">
                                        </span>
                                        <a wire:click="increaseSelectedSize({{ $selectedSize['id'] }})"
                                            class="btn btn-xs btn-light-success btn-icon"
                                            data-element="button" data-item="1">
                                            <div wire:loading
                                                wire:target="increaseSelectedSize({{ $selectedSize['id'] }})">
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
                                            <div wire:loading
                                                wire:target="detachSize({{ $selectedSize['id'] }})">
                                                <i class="spinner-border spinner-border-sm"></i>
                                            </div>
                                            <div wire:loading.remove
                                                wire:target="detachSize({{ $selectedSize['id'] }})">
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
                                        class="btn btn-xs btn-light-success btn-icon mr-2"
                                        data-element="button" data-item="1">
                                        <div wire:loading wire:target="decreaseSelectedSize('piece')">
                                            <i class="spinner-border spinner-border-sm"></i>
                                        </div>
                                        <div wire:loading.remove
                                            wire:target="decreaseSelectedSize('piece')">
                                            <i class="ki ki-minus icon-xs"></i>
                                        </div>
                                    </a>
                                    <span class="mr-2 font-weight-bolder">
                                        <input
                                            wire:change="manualSelectedSize($event.target.value, 'piece')"
                                            wire:model="quantityByPiece" type="text"
                                            style="width: 30px;" class="text-center"
                                            data-element="input">
                                    </span>
                                    <a wire:click="increaseSelectedSize('piece')"
                                        class="btn btn-xs btn-light-success btn-icon"
                                        data-element="button" data-item="1">
                                        <div wire:loading wire:target="increaseSelectedSize('piece')">
                                            <i class="spinner-border spinner-border-sm"></i>
                                        </div>
                                        <div wire:loading.remove
                                            wire:target="increaseSelectedSize('piece')">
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
        @endif

        <div class="line-height-sm mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <span class="block text-gray-700 text-sm font-bold">Total Quantity:</span>
        
                <span class="font-weight-bold">
                    {{ AttributeAccessor::format_quantity($totalQuantity) }}
                </span>
            </div>
    
            @error('totalQuantity')
                <span class="text-red-500">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="d-flex justify-content-between align-items-center mb-8">
            <span class="block text-gray-700 text-sm font-bold">Allowed Total Quantity:</span>
    
            <span class="font-weight-bold">
                {{ formattedNumber($allowedTotalQuantity) }}
            </span>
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
        renderSizesSelect();

        function renderItemsSelect() {
            $('#item-select').select2({
                placeholder: 'Select an item.',
                width: "100%",
                allowClear: true,
                ajax: {
                    url: "{{ route('truckingItems.items', $truckingId) }}",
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

        function renderSizesSelect() {
            $('#size-select').on('change', function(e) {
                @this.addSelectedSize(e.target.value);
                $('#size-select').val('');
            });
        }
    });
</script>

