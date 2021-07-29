<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <div class="card-title">
                    <h3>
                        @if($this->supplierItemId)
                            Edit Item Supplier
                        @else
                            Create Item Supplier
                        @endif
                    </h3>
                </div>
            </div>

            <div class="card-body">
                <form method="POST" wire:submit.prevent="submit">
                    @csrf

                    <div class="form-group">
                        <label for="item" class="col-md-4 col-form-label text-md-right">Items:</label>
                        <label for="item" class="col-sm-6 col-form-label pr-7">
                            {{ $item->name }}
                        </label>
                    </div>

                    {{-- Supplier --}}
                    @if(!$supplierItemId)
                        <div class="form-group row">
                            <label for="supplier_id" class="col-md-4 col-form-label text-md-right">Supplier:</label>
                            <div class="col-md-6">
                                <div wire:ignore>
                                    <select wire:model="selectedSupplier" class="form-control 
                                        @error('selectedSupplier') is-invalid @enderror" id="supplier_id">
                                        <option value=""></option>
                                        @foreach($suppliers as $supplier)
                                            <option value="{{ $supplier->id }}" 
                                                @if((isset($supplierItem) && $supplierItem->supplier_id == $supplier->id) 
                                                    || (request()->supplierId == $supplier->id))
                                                    selected="selected"
                                                @endif>
                                                {{ ucwords($supplier->name) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <small id="emailHelp" class="form-text text-muted">Only principal suppliers will be displayed here.</small>
                                </div>

                                @error('selectedSupplier')
                                    <span class="invalid-feedback ml-4 d-block" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <a href="{{ route('suppliers.create', ['from' => 
                                // $this->supplierItemId 
                                // ? route('items.edit', [$this->itemId, $this->supplierItemId]) : 
                                route('items.itemSupplierCreate', $this->itemId)]) }}" 
                                class="btn-sm btn-light">
                                <i class="icon-xl la la-plus"></i>
                            </a>
                        </div>
                    @else
                        <div class="form-group row">
                            <label for="supplier_id" class="col-md-4 col-form-label text-md-right">Supplier:</label>
                            <div class="col-md-6">
                                @if($supplierItem->supplier)
                                    <a href="{{ route('suppliers.show', $supplierItem->supplier->id) }}">
                                        {{ object_get($supplierItem->supplier, 'name', null) }}
                                    </a>
                                @else
                                    <span>{{ object_get($supplierItem->supplier, 'name', null) }}</span>
                                @endif
                            </div>
                            <input type="hidden" id="supplier_id" value="{{ $supplierItem->supplier_id }}"/>
                        </div>
                    @endif
                    {{-- Supplier --}}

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
                                <span class="invalid-feedback ml-4 d-block" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
                    {{-- Price --}}

                    {{-- Discount Rate --}}
                    <div class="form-group row">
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
                                <span class="invalid-feedback ml-4 d-block" role="alert">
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
                                <span class="invalid-feedback ml-4 d-block" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>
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
                            <span class="invalid-feedback ml-4 d-block" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                        </div>
                    </div>
                    {{-- Remarks --}}

                    {{-- Use Discount Rate --}}
                    <div class="form-group row">
                        <label for="isDiscountRate" class="col-md-4 text-md-right">Use Discount Rate:</label>

                        <div class="col-md-6">
                            <label class="checkbox">
                                <input wire:model="isDiscountRate" type="checkbox" id="isDiscountRate"
                                    @if($isDiscountRate) checked="checked" @endif>
                                <span></span>
                            </label>
                            @error('isDiscountRate')
                                <span class="invalid-feedback ml-4 d-block" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                    </div>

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
        $('#supplier_id').select2({
            placeholder: 'Select a supplier.',
            width: '100%',
        });

        $('#supplier_id').on('change', function (e) {
            @this.set('selectedSupplier', e.target.value);
        });
    });
</script>
