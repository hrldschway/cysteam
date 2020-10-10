<div id="suppliers">
    <div class="form-group">
        <label>Suppliers with Price <span class="text-danger">*</span></label>
        <select name="supplier_id" class="form-control" id="supplier">
            @if(isset($suppliers))
                @forelse ($suppliers as $supplier)
                    <option value="{{ $supplier['supplier']['id'] }}" {{ (isset($purchaseOrderItem) && $purchaseOrderItem->supplier_id == $supplier['supplier']['id'] ? 'selected' : null) }}>
                        {{ ucwords($supplier['supplier']['name']) }} - PHP {{ number_format($supplier['price'], 2) }}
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
            <span class="invalid-feedback ml-4" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
