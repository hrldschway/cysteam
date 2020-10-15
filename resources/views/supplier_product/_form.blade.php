<div class="form-group row">
    <label for="name" class="col-md-4 col-form-label text-md-right">Product Name:</label>

    <div class="col-md-6">
        <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $supplierProduct->name ?? null) }}" placeholder="Product Name" required autofocus>

        @error('name')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="price" class="col-md-4 col-form-label text-md-right">Price:</label>

    <div class="col-md-6">
        <input id="price" type="text" class="form-control @error('price') is-invalid @enderror" name="price" value="{{ old('price', $supplierProduct->price ?? null) }}" placeholder="Price" required autofocus>

        @error('price')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="remarks" class="col-md-4 col-form-label text-md-right">Remarks:</label>

    <div class="col-md-6">
        <input id="remarks" type="text" class="form-control @error('remarks') is-invalid @enderror" name="remarks" value="{{ old('remarks', $supplierProduct->remarks ?? null) }}" placeholder="Remarks" required autofocus>

        @error('remarks')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="supplier_id" class="col-md-4 col-form-label text-md-right">Supplier:</label>

    <div class="col-md-6">
        <select name="supplier_id" class="form-control" id="supplier_id">
            @foreach ($suppliers as $supplier)
                <option value="{{ $supplier->id }}" {{ (isset($supplierProduct) && $supplierProduct->supplier_id == $supplier->id ? 'selected' : null) }}>{{ ucwords($supplier->name) }}</option>
            @endforeach
        </select>

        @error('supplier_id')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>