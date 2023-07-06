<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>
                    @if ($bookingItemId)
                        Edit
                    @else
                        Create
                    @endif
                    Booking Item
                </h3>
            </div>

            <div class="card-body">
                <form method="POST" wire:submit.prevent="save">
                    @csrf

                    <div class="form-group row">
                        {{-- Booking Customer --}}
                        <label for="booking_id" class="col-md-4 col-form-label text-md-right">Booking:</label>
                        <div for="customer" class="col-md-6 form-control border-0">
                            <a class="col-form-label" href="{{ route('customers.show', $booking->customer->id) }}">
                                {{ object_get($booking->customer, 'name', null) }}
                            </a>
                        </div>
                        {{-- Booking Customer --}}

                        {{-- Booking Trucking --}}
                        @if ($truckingId)
                            <label for="booking_id" class="col-md-4 col-form-label text-md-right">Trucking:</label>
                            <div for="customer" class="col-md-6 form-control border-0">
                                <a class="col-form-label" href="{{ route('truckings.show', $booking->trucking->id) }}">
                                    {{ object_get($booking->trucking, 'name', null) }}
                                </a>
                            </div>
                        @endif
                        {{-- Booking Trucking --}}

                        {{-- Booking Item Item --}}
                        @if ($bookingItemId)
                            <label for="item_id" class="col-md-4 col-form-label text-md-right">Item:</label>
                            <div class="col-md-6 form-control border-0">
                                <a href="{{ route('items.show', $bookingItem->item_id) }}">
                                    {{ object_get(App\Models\Item::find($bookingItem->item_id), 'name', null) }}
                                </a>
                            </div>
                        @endif
                        {{-- Booking Item Item --}}
                    </div>

                    @if (!$bookingItemId)
                        {{-- Selected Supplier --}}
                        <div class="form-group row">
                            <label class="col-md-4 col-form-label text-md-right">Supplier:</label>
                            <div class="col-md-6">
                                <div wire:ignore>
                                    <select wire:model="selectedSupplier" id="supplier"></select>
                                </div>

                                @error('selectedSupplier')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        {{-- Selected Supplier --}}

                        {{-- Selected Category --}}
                        <div class="form-group row">
                            <label class="col-md-4 col-form-label text-md-right">Category:</label>
                            <div class="col-md-6">
                                <div wire:ignore>
                                    <select wire:model="selectedCategory" id="category"></select>
                                </div>

                                @error('selectedCategory')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        {{-- Selected Category --}}

                        {{-- Selected Item --}}
                        <div class="form-group row">
                            <label class="col-md-4 col-form-label text-md-right">Item:</label>
                            <div class="col-md-6">
                                <div wire:ignore>
                                    <select wire:model="selectedItem" id="item"></select>
                                </div>
                                <small class="form-text text-muted d-block font-italic">
                                    You can search for an item name and item code or a brand name
                                </small>

                                @error('selectedItem')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        {{-- Selected Item --}}

                        @if ($hasItemVariants)
                            {{-- Selected Variant --}}
                            <div class="form-group row">
                                <label class="col-md-4 col-form-label text-md-right">Variant:</label>
                                <div class="col-md-6">
                                    <div wire:ignore>
                                        <select wire:model="selectedVariant" id="variant"></select>
                                    </div>

                                    @if (!$this->selectedVariant)
                                        <span class="text-sm text-danger" role="alert">
                                            <strong>Please select a variant.</strong>
                                        </span>
                                    @enderror
                            </div>
                        </div>
                        {{-- Selected Variant --}}
                    @endif
                @endif

                {{-- Price --}}
                <div class="form-group row">
                    <label for="price" class="col-md-4 col-form-label text-md-right">
                        Price:
                    </label>
                    <div class="col-md-6">
                        <span class="form-control border-0 text-right">
                            @money($price ?? 0, 'PHP')
                        </span>
                    </div>
                </div>
                {{-- Price --}}

                {{-- Price with Tax --}}
                <div class="form-group row">
                    <label for="price" class="col-md-4 col-form-label text-md-right">
                        Price with Tax:
                    </label>
                    <div class="col-md-6">
                        <span class="form-control border-0 text-right">
                            @money($priceWithTax ?? 0, 'PHP')
                        </span>
                    </div>
                </div>
                {{-- Price with Tax --}}


                {{-- Markup Percentage --}}
                <div class="form-group row">
                    <label for="price" class="col-md-4 col-form-label text-md-right">
                        Markup:
                    </label>
                    <div class="col-md-6">
                        <div class="input-group">
                            <input wire:model="priceMarkupPercentage" type="text" class="form-control text-right"
                                placeholder="Enter markup" aria-label="Markup Percentage.">
                        </div>
                    </div>
                </div>
                {{-- Markup Percentage --}}

                <div class="form-group row">
                    <label class="col-md-4 col-form-label text-md-right">
                        Is markup percentage?
                    </label>
                    <div class="col-md-6">
                        <span class="switch switch-success switch-sm">
                            <label>
                                <input wire:model="isMarkupPercentage" type="checkbox" name="select" />
                                <span></span>
                            </label>
                        </span>
                    </div>
                </div>

                {{-- Markup Price --}}
                @if ($priceMarkupAmount)
                    <div class="form-group row">
                        <label for="priceWithTax" class="col-md-4 col-form-label text-md-right">
                            Markup Price:
                        </label>
                        <div class="col-md-6">
                            <span class="form-control border-0 text-right">
                                @money($priceWithTax ?? 0, 'PHP')
                                @if ($priceMarkupPercentage)
                                    + @money($priceMarkupAmount, 'PHP')
                                    ({{ number_format(floatval($priceMarkupPercentage), 2) }}{{ $this->isMarkupPercentage ? '%' : null }})
                                    = @money($taxedPriceWithMarkup, 'PHP')
                                @endif
                            </span>
                        </div>
                    </div>
                @endif
                {{-- Markup Price --}}

                @if (!$hasPricingItem)
                    <div class="form-group row">
                        <label for="price" class="col-md-4 col-form-label text-md-right">
                            Discount:
                        </label>
                        <div class="col-md-6">
                            <div class="input-group">
                                <input wire:model="discount" type="text" class="form-control text-right"
                                    placeholder="Enter discount" aria-label="discount.">
                            </div>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-4 col-form-label text-md-right">
                            Is discount percentage?
                        </label>
                        <div class="col-md-6">
                            <span class="switch switch-success switch-sm">
                                <label>
                                    <input wire:model="isPercentage" type="checkbox" checked="checked"
                                        name="select" />
                                    <span></span>
                                </label>
                            </span>
                        </div>
                    </div>
                @endif

                {{-- Discount --}}
                <div class="form-group row">
                    <label for="discount" class="col-md-4 col-form-label text-md-right">
                        Discount @if ($isPercentage) Rate
                        @endif:
                    </label>
                    <div class="col-md-6">
                        <span class="form-control border-0 text-right">
                            @if ($isPercentage)
                                {{ floatval($discount) }}%
                            @else
                                @money(floatval($discount) ?? 0, 'PHP')
                            @endif
                        </span>
                    </div>
                </div>
                {{-- Discount --}}

                {{-- Final Price --}}
                <div class="form-group row">
                    <label for="finalPrice" class="col-md-4 col-form-label text-md-right">
                        Final Price:
                    </label>
                    <div class="col-md-6">
                        <span class="form-control border-0 text-right">
                            @money($finalPrice ?? 0, 'PHP')
                        </span>
                    </div>
                </div>
                {{-- Final Price --}}

                {{-- Selected Sizes --}}
                @if ($selectedItem)
                    <div class="offset-md-1 col-md-9">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th row="50%">Size Name</th>
                                        <th class="text-right">Total Quantity</th>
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
                        </div>
                    </div>
                @endif
                {{-- Selected Sizes --}}

                <div class="form-group row">
                    {{-- Total Quantity --}}
                    <label for="quantity" class="col-md-4 col-form-label text-md-right">Total Quantity:</label>

                    <div class="col-md-6">
                        <span class="form-control border-0 text-right">
                            {{ $totalQuantity }}
                        </span>
                    </div>
                    {{-- Total Quantity --}}

                    {{-- Trucking Item Quantity --}}
                    @if ($truckingId)
                        <label for="quantity" class="col-md-4 col-form-label text-md-right">
                            Trucking Item Quantity:
                        </label>

                        <div class="col-md-6">
                            <span class="form-control border-0 text-right">
                                {{ $truckingItemQuantity }}
                            </span>
                        </div>
                    @endif
                    {{-- Trucking Item Quantity --}}

                    {{-- Allowed Total Quantity --}}
                    <label for="quantity" class="col-md-4 col-form-label text-md-right">Allowed Total
                        Quantity:</label>

                    <div class="col-md-6">
                        <span class="form-control border-0 text-right">
                            {{ $allowedTotalQuantity }}
                        </span>
                    </div>
                    {{-- Allowed Total Quantity --}}
                </div>

                {{-- Error Message --}}
                @if ($errorMessage)
                    <div class="form-group row">
                        <div class="offset-1 col-form-label col-9 alert alert-danger" role="alert">
                            {{ $errorMessage }}
                        </div>
                    </div>
                @endif
                {{-- Error Message --}}

                <div class="form-group row mb-0">
                    <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                        <button wire:loading.attr="disabled" type="submit" class="btn btn-primary"
                            @if (
                                ($booking->is_booking && $this->totalQuantity <= 0) ||
                                    $this->errorMessage ||
                                    ($this->hasItemVariants && !$this->selectedVariant)) disabled @endif>
                            @if ($bookingItemId) Update
                            @else
                                Create @endif
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
</div>

@push('scripts')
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
@endpush
