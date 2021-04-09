<div class="row">
    <div class="col-md-8">
        <!--begin::Card-->
        <div class="card card-custom gutter-b example example-compact">
            <div class="card-header">
                <h3 class="card-title"> Add Purchase Request Item </h3>
            </div>

            <div class="card-body">
                <!--begin::Form-->
                <form method="POST" wire:click.prevent="store()">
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
                                                @if($purchaseRequestItemId = $item->id)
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
                            <input wire:model.debounce.500ms="discountRate" id="discount_rate" type="text" class="form-control text-right @error('discount_rate') is-invalid @enderror" name="discount_rate" value="{{ old('discount_rate', $purchaseRequestItem->discount_rate ?? null) }}" placeholder="Enter the discount rate.">

                            @error('discount_rate')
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
                            <input wire:model="discount" type="text" class="form-control text-right @error('discount') is-invalid @enderror" name="discount" value="{{ old('discount', $purchaseRequestItem->discount ?? null) }}" placeholder="Enter the discount.">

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
                            <input wire:model="discountedPrice" type="text" class="form-control text-right @error('discounted_price') is-invalid @enderror" name="discounted_price" value="{{ old('discounted_price', $purchaseRequestItem->discounted_price ?? null) }}" readonly>

                            @error('discounted_price')
                                <span class="invalid-feedback mr-2" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    {{-- Discounted Price --}}

                    {{-- Quantity --}}
                    <div class="form-group row">
                        <label for="quantity" class="col-md-4 col-form-label text-md-right">Quantity:</label>

                        <div class="col-md-6">
                            <input id="quantity" type="text" step=".01" min="0" class="form-control text-right @error('quantity') is-invalid @enderror" name="quantity" value="{{ old('quantity', $purchaseRequestItem->quantity ?? null) }}" placeholder="Enter the quantity." required>

                            @error('quantity')
                                <span class="invalid-feedback mr-2" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    {{-- Quantity --}}

                    <div class="form-group row mb-0">
                        <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                Add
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
    </script>
@endpush
