<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <div class="card-title">
                    <h3>
                        @if($this->supplierItemId)
                            Edit Supplier Item
                        @else
                            Create Supplier Item
                        @endif
                    </h3>
                </div>
            </div>

            <div class="card-body">
                <form method="POST" wire:submit.prevent="submit">
                    @csrf

                    @if (!$from)
                        {{-- Item --}}
                        @if(!$supplierItemId)
                            <div class="form-group row">
                                <label for="item" class="col-md-4 col-form-label text-md-right">Item:</label>
                                <div class="col-md-6">
                                    <div wire:ignore>
                                        <select wire:model="selectedItem" class="form-control
                                            @error('selectedItem') is-invalid @enderror" id="item">
                                            <option value=""></option>
                                            @foreach($items as $item)
                                                <option value="{{ $item->id }}"
                                                    @if(isset($supplierItem) && $supplierItem->item_id == $item->id)
                                                        selected="selected"
                                                    @endif>
                                                    {{ ucwords($item->name) }}
                                                    @if ($item->brand)
                                                        - ({{ $item->brand->name ?? "" }})
                                                    @endif
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    @error('selectedItem')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <a href="{{ route('items.create', ['from' => $this->supplierItemId
                                    ? route('supplierItems.edit', [$this->supplierId, $this->supplierItemId])
                                    : route('supplierItems.create', $this->supplierId)]) }}"
                                    class="btn-sm btn-light">
                                    <i class="icon-xl la la-plus"></i>
                                </a>
                            </div>
                        @else
                            <div class="form-group row">
                                <label for="item_id" class="col-md-4 col-form-label text-md-right">Item:</label>
                                <div class="col-md-6 mt-3">
                                    @if($supplierItem->item)
                                        <a href="{{ route('items.show', $supplierItem->item->id) }}">
                                            {{ object_get($supplierItem->item, 'name', null) }}
                                        </a>
                                    @else
                                        <span>{{ object_get($supplierItem->item, 'name', null) }}</span>
                                    @endif
                                </div>
                                <input type="hidden" id="item_id" value="{{ $supplierItem->item_id }}"/>
                            </div>
                        @endif
                        {{-- Item --}}

                        {{-- Price --}}
                        <div class="form-group row">
                            <label for="price" class="col-md-4 col-form-label text-md-right">Price:</label>
                            <div class="col-md-6">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">₱</span>
                                    </div>
                                    <input type="text"
                                        class="form-control text-right
                                        @error('price') is-invalid @enderror"
                                        placeholder="Enter price."
                                        wire:model.debounce.1500ms="price">
                                </div>
                                @error('price')
                                    <span class="invalid-feedback ml-4" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        {{-- Price --}}

                        {{-- Selling Price --}}
                        @if ($supplierItem)
                            <div class="form-group row">
                                <label for="item_id" class="col-md-4 col-form-label text-md-right">Selling Price:</label>
                                <div class="col-md-6 mt-3">
                                    <span>@money(object_get($supplierItem->item, 'price_with_tax', 0), 'PHP')</span>
                                </div>
                            </div>
                        @endif
                        {{-- Selling Price --}}

                        {{-- Discount Rate --}}
                        {{-- <div class="form-group row">
                            <label for="discountRate" class="col-md-4 col-form-label text-md-right">Discount Rate:</label>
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
                                    <span class="invalid-feedback ml-4" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div> --}}
                        {{-- Discount Rate --}}

                        {{-- Discount --}}
                        {{-- <div class="form-group row">
                            <label for="discount" class="col-md-4 col-form-label text-md-right">Discount:</label>
                            <div class="col-md-6">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">₱</span>
                                    </div>
                                    <input wire:model="discount" type="text"
                                        class="form-control text-right
                                        @error('discount') is-invalid @enderror"
                                        placeholder="Enter discount.">
                                </div>
                                @error('discount')
                                    <span class="invalid-feedback ml-4" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div> --}}
                        {{-- Discount --}}

                        {{-- Remarks --}}
                        <div class="form-group row">
                            <label for="remarks" class="col-md-4 col-form-label text-md-right">Remarks:</label>

                            <div class="col-md-6">
                            <textarea wire:model="remarks" class="form-control
                                @error('remarks') is-invalid @enderror" rows="3"
                                placeholder="Enter remarks.">
                            </textarea>
                            @error('remarks')
                                <span class="invalid-feedback ml-4" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                            </div>
                        </div>
                        {{-- Remarks --}}

                        {{-- Use Discount Rate --}}
                            {{-- <div class="form-group row">
                                <label for="isDiscountRate" class="col-md-4 text-md-right">Use Discount Rate:</label>

                                <div class="col-md-6">
                                    <label class="checkbox">
                                        <input wire:model="isDiscountRate" type="checkbox" id="isDiscountRate"
                                            @if($isDiscountRate) checked="checked" @endif>
                                        <span></span>
                                    </label>
                                    @error('isDiscountRate')
                                        <span class="invalid-feedback ml-4" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div> --}}
                        {{-- Use Discount Rate --}}
                    @elseif ($from)
                        <div class="form-group row">
                            <label for="item_id" class="col-md-4 col-form-label text-md-right">Item:</label>
                            <div class="col-md-6 mt-3">
                                @if($supplierItem->item)
                                    <a href="{{ route('items.show', $supplierItem->item->id) }}">
                                        {{ object_get($supplierItem->item, 'name', null) }}
                                    </a>
                                @else
                                    <span>{{ object_get($supplierItem->item, 'name', null) }}</span>
                                @endif
                            </div>
                            <input type="hidden" id="item_id" value="{{ $supplierItem->item_id }}"/>
                        </div>

                        {{-- Selling Price --}}
                        @if ($supplierItem)
                            <div class="form-group row">
                                <label for="item_id" class="col-md-4 col-form-label text-md-right">Selling Price:</label>
                                <div class="col-md-6 mt-3">
                                    <span>@money(object_get($supplierItem->item, 'price_with_tax', 0), 'PHP')</span>
                                </div>
                            </div>
                        @endif
                        {{-- Selling Price --}}

                        {{-- Price --}}
                        <div class="form-group row">
                            <label for="price" class="col-md-4 col-form-label text-md-right">Price:</label>
                            <div class="col-md-6">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">₱</span>
                                    </div>
                                    <input type="text"
                                        class="form-control text-right
                                        @error('price') is-invalid @enderror"
                                        placeholder="Enter price."
                                        wire:model.debounce.1500ms="price">
                                </div>

                                <small class="form-text text-muted d-block font-italic">
                                    Input item price per unit.
                                </small>
                                @error('price')
                                    <span class="invalid-feedback ml-4" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
                        {{-- Price --}}
                    @endif

                    <div class="form-group row mb-0">
                        <div class="col-md-6 offset-md-4 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                @if($supplierItemId)
                                    Update
                                @else
                                    Create
                                @endif
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#item').select2({
            placeholder: 'Select an item.',
            width: '100%',
        });

        $('#item').on('change', function (e) {
            @this.set('selectedItem', e.target.value);
        });
    });
</script>
