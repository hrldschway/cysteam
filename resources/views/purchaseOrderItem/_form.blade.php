
<div class="card-body">
    <div class="form-group">
        <label>Medicine <span class="text-danger">*</span></label>

        <select name="medicine" class="form-control" id="medicine">
            @foreach ($medicines as $medicine)
                <option value="{{ $medicine->id }}" {{ (isset($purchaseOrderItem) && $purchaseOrderItem->medicine_id == $medicine->id ? 'selected' : null) }}>{{ ucwords($medicine->name) }}</option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label>Quantity <span class="text-danger">*</span></label>
        @error('quantity')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
        <input type="text" placeholder="Enter purchase order item quantity." class="form-control @error('quantity') is-invalid @enderror" name="quantity" value="{{ old('quantity', $purchaseOrderItem->quantity ?? null) }}" required/>
    </div>

    <div class="form-group">
        <label>Price <span class="text-danger">*</span></label>
        @error('price')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
        <input type="text" placeholder="Enter purchase order item price." class="form-control @error('price') is-invalid @enderror" name="price" value="{{ old('price', $purchaseOrderItem->price ?? null) }}" required/>
    </div>

</div>