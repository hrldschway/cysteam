
<div class="card-body">
    <div class="form-group">
        <label>Supplier <span class="text-danger">*</span></label>

        <select name="supplier" class="form-control" id="supplier">
            @foreach ($suppliers as $supplier)
                <option value="{{ $supplier->id }}" {{ (isset($purchaseOrder) && $purchaseOrder->supplier_id == $supplier->id ? 'selected' : null) }}>{{ ucwords($supplier->name) }}</option>
            @endforeach
        </select>
    </div>

    <div class="form-group">
        <label>Name <span class="text-danger">*</span></label>
        @error('name')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
        <input type="text" placeholder="Enter purchase order name." class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $purchaseOrder->name ?? null) }}" required/>
    </div>
    <div class="form-group mb-1">
        <label for="description">Description <span class="text-danger">*</span></label>
        @error('description')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
        <textarea id="description" placeholder="Enter purchase order description." class="form-control @error('description') is-invalid @enderror" rows="3" name="description" required>{{ old('description', $purchaseOrder->description ?? null) }}</textarea>
    </div>
</div>