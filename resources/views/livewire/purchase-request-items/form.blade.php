<div class="row">
    <div class="col-md-8">
        <!--begin::Card-->
        <div class="card card-custom gutter-b example example-compact">
            <div class="card-header">
                <h3 class="card-title"> 
                    @if($purchaseRequestItemId)
                        Edit
                    @else
                        Create
                    @endif 
                    Purchase Request Item
                </h3>
            </div>

            <div class="card-body">
                <!--begin::Form-->
                <form method="POST" wire:submit.prevent="store">
                    @csrf

                    {{-- Item --}}
                    @if(!$purchaseRequestItemId)
                        <div class="form-group row">
                            <label for="item_id" class="col-md-4 col-form-label text-md-right">Item:</label>

                            <div class="col-md-6">
                                <div wire:ignore>
                                    <select wire:model="selectedItem" class="form-control @error('item_id') is-invalid @enderror" id="item">
                                        <option value=""></option>
                                        @foreach ($items as $item)
                                            <option value="{{ $item->id }}" 
                                                @if($purchaseRequestItemId == $item->id)
                                                    selected
                                                @endif>
                                                {{ ucwords($item->name) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                @error('item_id')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                    @else
                        <div class="form-group row">
                            <label for="item_id" class="col-md-4 col-form-label text-md-right">Item:</label>
                            <label for="item_id" class="col-md-6 col-form-label text-right pr-7">
                                {{ object_get($purchaseRequestItem->item, 'name', null) }}
                            </label>
                            <input type="hidden" id="item_id" value="{{ $purchaseRequestItem->item_id }}"/>
                        </div>
                    @endif
                    {{-- Item --}}

                    {{-- Supplier --}}
                    <div class="form-group row">
                        <label for="supplier_id" class="col-md-4 col-form-label text-md-right">Supplier with Price:</label>
                        <div class="col-md-6">
                            <select wire:model="selectedSupplier" class="form-control" id="supplier">
                                <option value="" @if($selectedItem || object_get($purchaseRequestItem, 'item_id', false)) disabled @endif>Select a supplier.</option>
                                @foreach ($supplierItems as $supplierItem)
                                    <option value="{{ $supplierItem->supplier_id }}" 
                                        @if(object_get($purchaseRequestItem, 'supplier_id', 0) == $supplierItem->id)
                                            selected
                                        @endif>
                                        {{ ucwords(object_get($supplierItem->supplier, 'name', null)) }} 
                                        - @money($supplierItem->price, 'PHP')
                                    </option>
                                @endforeach
                            </select>

                            @error('supplier_id')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    {{-- Supplier --}}

                    {{-- Discount Rate --}}
                    <div class="form-group row">
                        <label for="discount_rate" class="col-md-4 col-form-label text-md-right">Discount Rate:</label>

                        <div class="col-md-6">
                            <div class="input-group">
                                <input wire:model.debounce.500ms="discountRate" 
                                    type="text" class="form-control text-right 
                                    @error('discountRate') is-invalid @enderror" 
                                    placeholder="Enter the discount rate.">
                                <div class="input-group-append">
                                    <span class="input-group-text">%</span>
                                </div>
                            </div>

                            @error('discountRate')
                                <span class="invalid-feedback mr-2" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    {{-- Discount Rate --}}

                    {{-- Discount --}}
                    <div class="form-group row">
                        <label for="discount" class="col-md-4 col-form-label text-md-right">Discount:</label>

                        <div class="col-md-6">
                            <input wire:model="discount" type="text" class="form-control text-right 
                                @error('discount') is-invalid @enderror" name="discount"
                                placeholder="Enter the discount.">

                            @error('discount')
                                <span class="invalid-feedback mr-2" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    {{-- Discount --}}

                    {{-- Discounted Price --}}
                    <div class="form-group row">
                        <label for="discounted_price" class="col-md-4 col-form-label text-md-right">Discounted Price:</label>

                        <div class="col-md-6">
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">₱</span>
                                </div>

                                <input wire:model="discountedPrice" type="text" class="form-control text-right @error('discounted_price') is-invalid @enderror" name="discounted_price" value="{{ old('discounted_price', $purchaseRequestItem->discounted_price ?? null) }}" readonly>
                            </div>

                            @error('discounted_price')
                                <span class="invalid-feedback mr-2" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    {{-- Discounted Price --}}
                    
                    {{-- Sizes --}}
                    <div class="form-group row">
                        <label for="size" class="col-md-4 col-form-label text-md-right">Select Sizes:</label>
                        <div class="col-md-6">
                            <select class="form-control" id="selectedSize">
                                <option value="" disabled selected @if(($selectedItem && $selectedSupplier) || object_get($purchaseRequestItem, 'item_id', false)) disabled @endif>Select a size.</option>
                                @foreach ($sizes as $size)
                                    <option value="{{ $size->id }}">
                                        {{ ucwords(object_get($size, 'name', null)) }}
                                    </option>
                                @endforeach
                            </select>

                            @error('selectedSizes')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    {{-- Sizes --}}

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
                                            <td class="text-right align-middle font-weight-bolder">
                                                <a wire:click="detachSize({{ $selectedSize['id'] }})" 
                                                    class="btn btn-xs btn-light-danger btn-icon mr-2">
                                                    <div wire:loading wire:target="detachSize({{ $selectedSize['id'] }})">
                                                        <i class="spinner-border spinner-border-sm"></i>
                                                    </div>
                                                    <div wire:loading.remove wire:target="detachSize({{ $selectedSize['id'] }})">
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

                    {{-- Quantity --}}
                    <div class="form-group row">
                        <label for="quantity" class="col-md-4 col-form-label text-md-right">Total Quantity:</label>

                        <div class="col-md-6">
                            <input wire:model="totalQuantity" class="form-control text-right 
                                @error('totalQuantity') is-invalid @enderror" name="quantity" readonly>

                            @error('totalQuantity')
                                <span class="invalid-feedback mr-2" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    {{-- Quantity --}}

                    <div class="form-group row mb-0">
                        <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary"
                                @if($totalQuantity == 0) disabled @endif>
                                @if($purchaseRequestItemId)
                                    Update
                                @else
                                    Create
                                @endif
                            </button>
                        </div>
                    </div>
                </form>
                <!--end::Form-->
            </div>
        </div>
        <!--end::Card-->
    </div>
</div>

@push('scripts')
    <script>
        $(document).ready(function() {
            $('#item').select2({
                placeholder: 'Select an item.',
                width: 'resolve',
                dropdownAutoWidth: true,
            });
        });

        $('#item').on('change', function (e) {
            @this.set('selectedItem', e.target.value);
        });

        $('#selectedSize').on('change', function (e) {
            @this.addSelectedSize(e.target.value);
            $('#selectedSize').val('');
        });
    </script>
@endpush
