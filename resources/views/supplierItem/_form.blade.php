
<div class="card-body">
    <div class="form-group">
        <label>Medicine <span class="text-danger">*</span></label>
        <select name="medicine" class="form-control" id="medicine">
            @foreach ($medicines as $medicine)
                <option value="{{ $medicine->id }}" {{ (isset($supplierItem) && $supplierItem->medicine_id == $medicine->id ? 'selected' : null) }}>{{ ucwords($medicine->name) }}</option>
            @endforeach
        </select>

        @error('medicine')
            <span class="invalid-feedback ml-4" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

    <div class="form-group">
        <label>Price <span class="text-danger">*</span></label>
        <input type="text" placeholder="Enter purchase order item price." class="form-control @error('price') is-invalid @enderror" name="price" value="{{ old('price', $supplierItem->price ?? null) }}" required/>
        @error('price')
            <span class="invalid-feedback ml-4" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

    <div class="form-group">
        <label>Remarks <span class="text-danger">*</span></label>
        <textarea id="remarks" placeholder="Enter supplier item remarks." class="form-control @error('remarks') is-invalid @enderror" rows="3" name="remarks" required>{{ old('remarks', $supplierItem->remarks ?? null) }}</textarea>
        @error('remarks')
            <span class="invalid-feedback ml-4" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

</div>
