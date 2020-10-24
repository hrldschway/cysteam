<div id="suppliers">
    <div class="form-group row">
        <label for="supplier_id" class="col-md-4 col-form-label text-md-right">Supplier with Price:</label>

        <div class="col-md-6">
            <select name="supplier_id" class="form-control" id="supplier">
                @if(isset($suppliers))
                    @forelse ($suppliers as $supplier)
                        <option value="{{ $supplier['supplier']['id'] }}" {{ (isset($purchaseOrderItem) && $purchaseOrderItem->supplier_id == $supplier['supplier']['id'] ? 'selected' : null) }}>
                            {{ ucwords($supplier['supplier']['name']) }} - {{ $supplier['price'] }}
                            <?php $price = $supplier['price']; ?>
                        </option>
                    @empty
                        <option value="0" disabled selected>No supplier found.</option>
                    @endforelse
                @else
                    <option value="0" disabled selected>No supplier found.</option>
                @endif
            </select>
            @error('supplier_id')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
</div>
