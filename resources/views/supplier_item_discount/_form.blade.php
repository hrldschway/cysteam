<div class="form-group row">
    <label for="supplier_item" class="col-md-4 col-form-label text-md-right">Supplier Item:</label>

        <div class="input-group ml-4" style="width: 46.5%">
            <div class="input-group-text form-control rounded text-truncate">
                {{ $supplierItem->item->name }}
            </div>
            <input type="hidden" name="supplier_item_id" value="{{ $supplierItem->id }}">
        </div>
    @error('supplier_item_id')
        <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
    @enderror
</div>

<div class="form-group row">
    <label for="discount" class="col-md-4 col-form-label text-md-right">Discount:</label>

    <div class="col-md-6">
        <input id="discount" type="discount" class="form-control @error('discount') is-invalid @enderror" name="discount" value="{{ old('discount', $supplierItemDiscount->discount ?? null) }}"  placeholder="Discount" autofocus>

        @error('discount')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="description" class="col-md-4 col-form-label text-md-right">Description:</label>

    <div class="col-md-6">
        <textarea id="description" placeholder="Enter Description" class="form-control @error('description') is-invalid @enderror" rows="3" name="description">{{ old('description', $supplierItemDiscount->description ?? null) }}</textarea>
        
        @error('description')
            <span class="invalid-feedback ml-4" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="is_percentage" class="col-md-4 text-md-right">Percentage:</label>

    <div class="col-md-6">
        <label class="checkbox">
            <input type="hidden" name="is_percentage" value="0">
            <input type="checkbox" id="is_percentage" name="is_percentage" value="1"
            @if(old('is_percentage', $supplierItemDiscount->is_percentage ?? 1)) checked @endif >
            <span></span>
        </label>
        @error('is_percentage')
            <span class="invalid-feedback ml-4" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
