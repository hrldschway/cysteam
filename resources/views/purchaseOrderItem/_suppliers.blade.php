<div id="suppliers">
    <div class="form-group">
        <label>Suppliers <span class="text-danger">*</span></label>
        <select name="supplier" class="form-control" id="supplier">
            @if(isset($suppliers))
                @forelse ($suppliers as $supplier)
                    <option value="{{ $supplier->id }}" {{ (isset($purchaseOrderItem) && $purchaseOrderItem->supplier_id == $supplier->id ? 'selected' : null) }}>{{ ucwords($supplier->name) }}</option>
                @empty
                    <option value="0" disabled selected>No supplier found.</option>
                @endforelse
            @endif
        </select>
        @error('supplier')
            <span class="invalid-feedback ml-4" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
    <div class="form-group">
        <label>Price <span class="text-danger">*</span></label>
        <span class="form-control" id="price">0.00</span>
    </div>
</div>
