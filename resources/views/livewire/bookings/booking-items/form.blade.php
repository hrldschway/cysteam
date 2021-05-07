<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3>
                    @if($bookingItemId)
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
                        <label for="booking_id" class="col-md-4 col-form-label text-md-right">Booking:</label>
                        <label for="booking_id" class="col-md-6 col-form-label pr-7">
                            @if (!$booking->customer->company)
                                {{ $booking->customer->personnel_name }}
                            @else
                                {{ $booking->customer->company }} - 
                                @if(env('DISTRIBUTOR_POS'))
                                    ({{ $booking->customer->extension_name }})
                                @else
                                    ({{ $booking->customer->personnel_name }})
                                @endif
                            @endif
                        </label>
                    </div>

                    @if($bookingItemId)
                        <div class="form-group row">
                            <label for="item_id" class="col-md-4 col-form-label text-md-right">Item:</label>
                            <a href="{{ route('items.show', $bookingItem->item_id) }}" for="item_id" 
                                class="col-md-6 col-form-label text-right pr-7">
                                {{ object_get(App\Models\Item::find($bookingItem->item_id), 'name', null) }}
                            </a>
                        </div>
                    @else
                        {{-- Selected Supplier --}}
                        <div class="form-group row">
                            <label for="selectedSupplier" class="col-md-4 col-form-label text-md-right">Supplier:</label>
                            <div class="col-md-6">
                                <select wire:model="selectedSupplier" id="supplier" class="form-control 
                                    @error('selectedSupplier') is-invalid @enderror">
                                    <option value="" selected>Select a supplier.</option>
                                    @foreach($suppliers as $supplier)
                                        <option value="{{ $supplier->id }}">
                                            {{ $supplier->name }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('selectedSupplier')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        {{-- Selected Supplier --}}

                        {{-- Selected Category --}}
                        @if($categories->isNotEmpty())
                            <div class="form-group row">
                                <label for="selectedCategory" class="col-md-4 col-form-label text-md-right">Category:</label>
                                <div class="col-md-6">
                                    <select wire:model="selectedCategory" id="category" class="form-control 
                                        @error('selectedCategory') is-invalid @enderror">
                                        <option value="" default>Select a category.</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}">
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('selectedCategory')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        @endif
                        {{-- Selected Category --}}

                        {{-- Selected Item --}}
                        @if($items->isNotEmpty())
                            <div class="form-group row">
                                <label for="selectedItem" class="col-md-4 col-form-label text-md-right">Item:</label>
                                <div class="col-md-6">
                                    <select wire:model="selectedItem" id="item_id" class="form-control 
                                        @error('selectedItem') is-invalid @enderror">
                                        <option value="" default hidden>Select an item.</option>
                                        @foreach($items as $item)
                                            <option value="{{ $item->id }}">
                                                {{ $item->name }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('selectedItem')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        @endif
                        {{-- Selected Item --}}
                    @endif

                    {{-- Price --}}
                    <div class="form-group row">
                        <label for="price" class="col-md-4 col-form-label text-md-right">Price:</label>
                        <div class="col-md-6">
                            <span class="form-control border-0 text-right">
                                @money($price ?? 0, 'PHP')
                            </span>
                        </div>
                    </div>
                    {{-- Price --}}

                    {{-- Price with Tax --}}
                    <div class="form-group row">
                        <label for="priceWithTax" class="col-md-4 col-form-label text-md-right">Price with Tax:</label>
                        <div class="col-md-6">
                            <span class="form-control border-0 text-right">
                                @money($priceWithTax ?? 0, 'PHP')
                            </span>
                        </div>
                    </div>
                    {{-- Price with Tax --}}

                    {{-- Discount Rate --}}
                    <div class="form-group row">
                        <label for="discountRate" class="col-md-4 col-form-label text-md-right">Discount Rate:</label>
                        <div class="col-md-6">
                            <span class="form-control border-0 text-right">
                                {{ $discountRate }}%
                            </span>
                        </div>
                    </div>
                    {{-- Discount Rate --}}

                    {{-- Discounted Price --}}
                    <div class="form-group row">
                        <label for="discountedPrice" class="col-md-4 col-form-label text-md-right">Discounted Price:</label>
                        <div class="col-md-6">
                            <span class="form-control border-0 text-right">
                                @money($discountedPrice ?? 0, 'PHP')
                            </span>
                        </div>
                    </div>
                    {{-- Discounted Price --}}

                    {{-- Selected Sizes --}}
                    <div class="offset-md-1 col-md-9">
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
                                    @foreach($selectedSizes as $selectedSize)
                                        <tr class="item-wrapper" style="border-bottom: 0">
                                            <td class="align-middle">
                                                <div class="d-inline-flex flex-column">
                                                    <span>
                                                        {{ object_get(App\Models\Size::find($selectedSize['id']), 'name', null) }}
                                                    </span>
                                                </div>
                                            </td>
                                            <td class="text-center align-middle">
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
                                            <td></td>
                                        </tr>
                                    @endforeach
                                    
                                    <tr class="item-wrapper" style="border-bottom: 0">
                                        <td class="align-middle">
                                            <div class="d-inline-flex flex-column">
                                                <span>Piece</span>
                                            </div>
                                        </td>
                                        <td class="text-center align-middle">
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
                                        <td></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    {{-- Selected Sizes --}}
                    
                    {{-- Total Quantity --}}
                    <div class="form-group row">
                        <label for="quantity" class="col-md-4 col-form-label text-md-right">Total Quantity:</label>

                        <div class="col-md-6">
                            <span class="form-control border-0 text-right">
                                {{ $totalQuantity }}
                            </span>
                        </div>
                    </div>
                    {{-- Total Quantity --}}
                    
                    {{-- Allowed Total Quantity --}}
                    <div class="form-group row">
                        <label for="quantity" class="col-md-4 col-form-label text-md-right">Allowed Total Quantity:</label>

                        <div class="col-md-6">
                            <span class="form-control border-0 text-right">
                                {{ $allowedTotalQuantity }}
                            </span>
                        </div>
                    </div>
                    {{-- Allowed Total Quantity --}}

                    {{-- Error Message --}}
                    @if($errorMessage)
                        <div class="form-group row">
                            <div class="offset-1 col-form-label col-9 alert alert-danger" role="alert">
                                {{ $errorMessage }}
                            </div>
                        </div>
                    @endif
                    {{-- Error Message --}}

                    <div class="form-group row mb-0">
                        <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary" @if($totalQuantity <= 0 || $this->errorMessage) disabled @endif>
                                @if($bookingItemId) Update @else Create @endif
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    $('#category').on('change', function (e) {
        @this.set('selectedCategory', e.target.value);
    });

    $('#supplier').on('change', function (e) {
        @this.set('selectedSupplier', e.target.value);
    });

    $('#item_id').on('change', function (e) {
        @this.set('selectedItem', e.target.value);
    });
    
    $('#selectedSize').on('change', function (e) {
        @this.addSelectedSize(e.target.value);
        $('#selectedSize').val('');
    });
</script>