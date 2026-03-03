<div>
    <div class="card card-custom">
        <div class="card-header flex-wrap">
            <div class="card-title">
                <h3 class="card-label">
                    @if ($bookingItemId)
                        Update
                    @else
                        Create
                    @endif
                    Booking Item
                </h3>
            </div>
        </div>
        <div class="card-body">
            <div class="col-md-12 d-flex px-0">
                <div class="col-md-6 pl-0">
                    <div class="d-flex mb-2">
                        <label for="truckingId" class="block text-gray-700 text-sm font-bold mb-0 mr-2 text-left col-md-3 pl-0">
                            Booking:
                        </label>
                        <a href="{{ route('customers.show', $booking->customer->id) }}">
                            {{ $booking->customer->name }}
                        </a>
                    </div>
                    
                    {{-- VAT Type Indicator --}}
                    <div class="d-flex mb-2">
                        <label class="block text-gray-700 text-sm font-bold mb-0 mr-2 text-left col-md-3 pl-0">
                            VAT Type:
                        </label>
                        <span class="badge 
                            @if(($booking->vat_type ?? 'vat_sale') === 'vat_sale') badge-success
                            @elseif($booking->vat_type === 'zero_rated') badge-info
                            @else badge-warning @endif">
                            @switch($booking->vat_type ?? 'vat_sale')
                                @case('vat_sale') VAT Sale @break
                                @case('zero_rated') Zero Rated @break
                                @case('vat_exempt') VAT Exempt @break
                                @default VAT Sale @break
                            @endswitch
                        </span>
                    </div>
                    @if($truckingId)
                        <div class="d-flex mb-2">
                            <label for="truckingId" class="block text-gray-700 text-sm font-bold mb-0 mr-2 w-25">
                                Trucking:
                            </label>
                            <a href="{{ route('truckings.show', $booking->trucking->id) }}">
                                {{ $booking->trucking->name }}
                            </a>
                        </div>
                    @endif
        
                    @if($bookingItemId)
                        <div class="d-flex mb-4">
                            <label for="truckingId" class="block text-gray-700 text-sm font-bold mb-0 mr-2 text-left col-md-3 pl-0">
                                Item:
                            </label>
                            <a href="{{ route('items.show', $bookingItem->item_id) }}">
                                {{ object_get(App\Models\Item::find($bookingItem->item_id), 'name', null) }}
                            </a>
                        </div>
                    @endif
                    @if(!$bookingItemId)
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-1">
                                Supplier
                            </label>
                            <div wire:ignore>
                                <select wire:model="selectedSupplier" id="supplier"
                                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                                </select>
                            </div>
                            @error('selectedSupplier') 
                                <span class="text-red-500">
                                    {{ $message }}
                                </span> 
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-1">
                                Category
                            </label>
                            <div wire:ignore>
                                <select wire:model="selectedCategory" id="category"
                                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                                </select>
                            </div>
                            @error('selectedCategory') 
                                <span class="text-red-500">
                                    {{ $message }}
                                </span> 
                            @enderror
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-1">
                                Item
                            </label>
                            <div wire:ignore>
                                <select wire:model="selectedItem" id="item"
                                    class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                                </select>
                            </div>
                            <small class="form-text text-muted d-block font-italic">
                                You can search for an item name and item code or a brand name
                            </small>
                            @error('selectedItem') 
                                <span class="text-red-500">
                                    {{ $message }}
                                </span> 
                            @enderror
                        </div>
                        @if($hasItemVariants)
                            <div class="mb-4">
                                <label class="block text-gray-700 text-sm font-bold mb-1">
                                    Variant
                                </label>
                                <div wire:ignore>
                                    <select wire:model="selectedVariant" id="variant"
                                        class="appearance-none border rounded w-full p-3 text-gray-700 leading-tight focus:outline-none text-md">
                                    </select>
                                </div>
                                @if(!$this->selectedVariant) 
                                    <span class="text-red-500">
                                        Please select a variant.
                                    </span> 
                                @endif
                            </div>
                        @endif
                    @endif
                    @if($booking->is_custom_price)
                        <div class="d-flex align-items-center mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-0">
                                Custom Price:
                            </label>
                            <label class="ml-2 checkbox checkbox-square checkbox-primary">
                                <input wire:model="isCustomPrice" type="checkbox" />
                                <span class="mr-1"></span>
                            </label>
                        </div>
                    @endif
                    @if($isCustomPrice)
                        <div class="mb-4">
                            <input wire:model.debounce.500ms="customPrice" type="text" placeholder="Enter custom price"
                                class="appearance-none border rounded w-full text-right p-3 text-gray-700 leading-tight focus:outline-none text-md">
                            
                            <small class="form-text text-muted d-block font-italic">
                                The item default price with tax is @money($priceWithTax, 'PHP')
                            </small>
                            @error('customPrice')
                                <span class="text-red-500">
                                    {{ $message }}
                                </span>
                            @enderror
                        </div>
                    @else
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center mb-4">
                                <label for="truckingId" class="block text-gray-700 text-sm font-bold mb-0 mr-2">
                                    Price:
                                </label>
                                <span class="text-dark-75">
                                    @money($price ?? 0, 'PHP')
                                </span>
                            </div>
                            <div class="d-flex align-items-center mb-4">
                                <label for="truckingId" class="block text-gray-700 text-sm font-bold mb-0 mr-2">
                                    @if(($booking->vat_type ?? 'vat_sale') === 'vat_sale')
                                        Price with VAT:
                                    @else
                                        Price (No VAT):
                                    @endif
                                </label>
                                <span class="text-dark-75">
                                    @money($priceWithTax ?? 0, 'PHP')
                                </span>
                                @if(($booking->vat_type ?? 'vat_sale') !== 'vat_sale')
                                    <small class="text-muted ml-2">({{ ucwords(str_replace('_', ' ', $booking->vat_type)) }})</small>
                                @endif
                            </div>
                        </div>
                        <div class="mb-4 w-100">
                            <label class="block text-gray-700 text-sm font-bold mb-1">
                                Markup
                            </label>
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="input-group">
                                    <input wire:model="priceMarkupPercentage" type="text"
                                        class="form-control text-right">

                                    <div class="input-group-append">
                                        <span class="input-group-text" data-toggle="tooltip" title="Input Price without Tax">
                                            <span class="text-dark-50 font-weight-bolder">
                                                {{ $isMarkupPercentage ? '%' : '₱' }}
                                            </span>
                                        </span>
                                    </div>

                                    @error('priceMarkupPercentage')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
            
                                <span class="switch switch-success switch-sm ml-3">
                                    <label>
                                        <input wire:model="isMarkupPercentage" type="checkbox" name="select" />
                                        <span></span>
                                    </label>
                                </span>
                            </div>
                        </div>
                        <div class="d-flex align-items-center mb-4">
                            <label for="truckingId" class="block text-gray-700 text-sm font-bold mb-0 mr-2">
                                Markup Price:
                            </label>
                            <span class="text-dark-75">
                                @money($priceWithTax ?? 0, 'PHP')
                                @if ($priceMarkupPercentage)
                                    + @money($priceMarkupAmount, 'PHP')
                                    ({{ number_format(floatval($priceMarkupPercentage), 2) }}{{ $this->isMarkupPercentage ? '%' : null }})
                                    = @money($taxedPriceWithMarkup, 'PHP')
                                @endif
                            </span>
                        </div>
                    @endif
                </div>
                <div style="border-right: 1px solid #eee"></div>
                <div class="col-md-6 pr-0">
                    {{-- @if(!$booking->is_custom_price) --}}
                        @if(!$hasPricingItem)
                            <div class="mb-4 w-100">
                                <label class="block text-gray-700 text-sm font-bold mb-1">
                                    Discount
                                </label>
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="input-group">
                                        <input wire:model="discount" type="text"
                                            class="form-control text-right">

                                        <div class="input-group-append">
                                            <span class="input-group-text" data-toggle="tooltip" title="Input Price without Tax">
                                                <span class="text-dark-50 font-weight-bolder">
                                                    {{ $isPercentage ? '%' : '₱' }}
                                                </span>
                                            </span>
                                        </div>

                                        @error('discount')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                
                                    <span class="switch switch-success switch-sm ml-3">
                                        <label>
                                            <input wire:model="isPercentage" type="checkbox" name="select" />
                                            <span></span>
                                        </label>
                                    </span>
                                </div>
                            </div>
                        @endif

                        <div class="d-flex align-items-center mb-4">
                            <label for="truckingId" class="block text-gray-700 text-sm font-bold mb-0 mr-2">
                                Discount @if ($isPercentage) Rate @endif:
                            </label>
                            <span class="text-dark-75">
                                @php
                                    $value = $discount;

                                    if ($value <= 0 || $value == (int)$value) {
                                        $discountValue = number_format($value, 0);
                                    } else {
                                        $discountValue = number_format($value, 2);
                                    }
                                @endphp
                                @if ($isPercentage)
                                    {{ $discountValue ?? 0 }}%
                                @else
                                    @money($discountValue ?? 0, 'PHP')
                                @endif
                            </span>
                        </div>
                    {{-- @endif --}}
                    
                    @if($selectedItem)
                        <div class="d-flex align-items-center justify-content-center mb-4 bg-light-success p-5 rounded">
                            <label for="truckingId" class="block text-dark-50 text-lg font-weight-bolder mb-0 mr-2">
                                Final Price:
                            </label>
                            <span class="text-dark-75 text-lg font-weight-bolder">
                                @money($finalPrice ?? 0, 'PHP')
                            </span>
                        </div>
                        <table class="table table-separate table-head-custom table-checkable dataTable no-footer dtr-inline">
                            <thead>
                                <th>Size Name</th>
                                <th class="text-right">Total Quantity</th>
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
                                        <td class="text-right align-middle">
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
                                    </tr>
                                @endforeach

                                <tr class="item-wrapper" style="border-bottom: 0">
                                    <td class="align-middle">
                                        <div class="d-inline-flex flex-column">
                                            <span>Piece</span>
                                        </div>
                                    </td>
                                    <td class="text-right align-middle">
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
                                </tr>
                            </tbody>
                        </table>
                        <div class="d-flex align-items-center mb-2">
                            <label for="truckingId" class="block text-gray-700 text-sm font-bold mb-0 mr-2">
                                Total Quantity:
                            </label>
                            <span class="text-dark-75">
                                @php
                                    $value = $totalQuantity;

                                    if ($value <= 0 || $value == (int)$value) {
                                        $totalQuantityValue = number_format($value, 0);
                                    } else {
                                        $totalQuantityValue = number_format($value, 2);
                                    }
                                @endphp
                                {{ $totalQuantityValue }}
                            </span>
                        </div>
                        @if($truckingId)
                            <div class="d-flex align-items-center mb-2">
                                <label for="truckingId" class="block text-gray-700 text-sm font-bold mb-0 mr-2">
                                    Trucking Item Quantity:
                                </label>
                                <span class="text-dark-75">
                                    @php
                                        $value = $truckingItemQuantity;

                                        if ($value <= 0 || $value == (int)$value) {
                                            $truckingItemQuantityValue = number_format($value, 0);
                                        } else {
                                            $truckingItemQuantityValue = number_format($value, 2);
                                        }
                                    @endphp
                                    {{ $truckingItemQuantityValue }}
                                </span>
                            </div>
                        @endif
                        <div class="d-flex align-items-center mb-2">
                            <label for="truckingId" class="block text-gray-700 text-sm font-bold mb-0 mr-2">
                                Allowed Total Quantity:
                            </label>
                            <span class="text-dark-75">
                                @php
                                    $value = $allowedTotalQuantity;

                                    if ($value <= 0 || $value == (int)$value) {
                                        $allowedTotalQuantityValue = number_format($value, 0);
                                    } else {
                                        $allowedTotalQuantityValue = number_format($value, 2);
                                    }
                                @endphp
                                {{ $allowedTotalQuantityValue }}
                            </span>
                        </div>
                        @if($errorMessage)
                            <div class="w-100 mb-3">
                                <div class="bg-danger px-3 py-1 rounded">
                                    <span class="text-white text-sm" style="font-weight: 400">
                                        {{ $errorMessage }}
                                    </span>
                                </div>
                            </div>
                        @endif
                    @endif
                </div>
            </div>
            
            <div class="bg-white-50 flex justify-end mt-8">
                <span class="flex w-full rounded-md mt-0 w-auto">
                    <button wire:click="$emit('closeModal')" type="button"
                        class="inline-flex justify-center w-full rounded-md bg-red-500 text-md px-4 py-3 text-white leading-6 font-bold hover:text-gray-700 focus:outline-none focus:border-blue-300-blue transition ease-in-out sm:text-md sm:leading-5">
                        Close
                    </button>
                </span>
    
                <span class="flex w-full rounded-md ml-3 w-auto">
                    <button wire:click.prevent="save" class="bg-blue-500 text-white font-bold py-2 px-4 rounded" wire:loading.attr="disabled" wire:target="save"
                        @if (($booking->is_booking && $this->totalQuantity <= 0) || $this->errorMessage ||
                        ($this->hasItemVariants && !$this->selectedVariant)) disabled style="cursor: not-allowed" @endif>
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
</div>

<script>
    $(document).ready(function() {
        renderSuppliersSelect();
        renderCategoriesSelect();
        renderItemsSelect();

        $('#supplier').on('change', function(e) {
            @this.set('selectedSupplier', e.target.value);
            $('#category').empty();
            $('#item').empty();
            renderCategoriesSelect(e.target.value);
            renderItemsSelect(e.target.value)
        });

        $('#category').on('change', function(e) {
            @this.set('selectedCategory', e.target.value);
            $('#item').empty();
            renderItemsSelect($('#supplier').val(), e.target.value)
        });

        $('#item').on('change', function(e) {
            @this.set('selectedItem', e.target.value);
        });

        $('#selectedSize').on('change', function(e) {
            @this.addSelectedSize(e.target.value);
            $('#selectedSize').val('');
        });
    });

    function renderSuppliersSelect() {
        $('#supplier').select2({
            placeholder: 'Select a supplier.',
            width: "100%",
            allowClear: true,
            ajax: {
                url: "{{ route('bookings.suppliers', $booking->id) }}",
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
    }

    function renderCategoriesSelect(supplierId = null) {
        $('#category').select2({
            placeholder: 'Select a category.',
            width: "100%",
            allowClear: true,
            ajax: {
                url: "{{ route('bookings.categories', [$booking->id]) }}",
                data: function(params) {
                    var query = {
                        selectedSupplier: supplierId,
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
    }

    function renderItemsSelect(supplierId = null, categoryId = null) {
        $('#item').select2({
            placeholder: 'Select an item.',
            width: "100%",
            ajax: {
                url: "{{ route('bookings.items', [$booking->id]) }}",
                data: function(params) {
                    var query = {
                        selectedSupplier: supplierId,
                        selectedCategory: categoryId,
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
    }

    window.addEventListener('render-item-variant-select', event => {
        console.log('selected item: ', @this.selectedItem);
        $('#variant').select2({
            placeholder: 'Select item variant.',
            width: '100%',
            ajax: {
                url: "{{ route('bookings.itemVariants') }}",
                data: function(params) {
                    var query = {
                        item: @this.selectedItem,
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
        })

        $('#variant').on('change', function(e) {
            @this.set('selectedVariant', e.target.value);
        });
    })
</script>
