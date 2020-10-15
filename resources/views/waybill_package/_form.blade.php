<div class="form-group row">
    <label for="type" class="col-md-4 col-form-label text-md-right">Type:</label>

    <div class="col-md-6">
        <input id="type" type="text" class="form-control @error('type') is-invalid @enderror" name="type" value="{{ old('type', $package->type ?? null) }}" placeholder="Type" required autofocus>

        @error('shipped_date')
            <span class="invalid-feedback ml-4" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="quantity" class="col-md-4 col-form-label text-md-right">Quantity:</label>

    <div class="col-md-6">
        <input id="quantity" type="text" class="form-control @error('quantity') is-invalid @enderror" name="quantity" value="{{ old('quantity', $package->quantity ?? null) }}" placeholder="Quantity" required autofocus>

        @error('shipped_date')
            <span class="invalid-feedback ml-4" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="measurement" class="col-md-4 col-form-label text-md-right">Measurement:</label>

    <div class="col-md-6">
        <input id="measurement" type="text" class="form-control @error('measurement') is-invalid @enderror" name="measurement" value="{{ old('measurement', $package->measurement ?? null) }}" placeholder="Measurement" required autofocus>

        @error('shipped_date')
            <span class="invalid-feedback ml-4" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="description" class="col-md-4 col-form-label text-md-right">Description:</label>

    <div class="col-md-6">
        <input id="description" type="text" class="form-control @error('description') is-invalid @enderror" name="description" value="{{ old('description', $package->description ?? null) }}" placeholder="Description" required autofocus>

        @error('shipped_date')
            <span class="invalid-feedback ml-4" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="remarks" class="col-md-4 col-form-label text-md-right">Remarks:</label>

    <div class="col-md-6">
        <input id="remarks" type="text" class="form-control @error('remarks') is-invalid @enderror" name="remarks" value="{{ old('remarks', $package->remarks ?? null) }}" placeholder="Remarks" required autofocus>

        @error('shipped_date')
            <span class="invalid-feedback ml-4" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="waybill_id" class="col-md-4 col-form-label text-md-right">Transaction Number:</label>

    <div class="col-md-6">
        <select name="waybill_id" class="form-control" id="waybill_id">
            @foreach ($waybills as $waybill)
                <option value="{{ $waybill->id }}" {{ (isset($package) && $package->waybill_id == $waybill->id ? 'selected' : null) }}>{{ ucwords($waybill->transaction_number) }}</option>
            @endforeach
        </select>

        @error('shipped_date')
            <span class="invalid-feedback ml-4" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>