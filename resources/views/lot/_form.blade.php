<div class="form-group row">
    <label for="lot_number" class="col-md-4 col-form-label text-md-right">Lot Number:</label>

    <div class="col-md-6">
        <input id="lot_number" type="text" class="form-control @error('lot_number') is-invalid @enderror" name="lot_number" value="{{ old('lot_number', $lot->lot_number ?? null) }}" placeholder="Lot Number" required autofocus>

        @error('lot_number')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>
<div class="form-group row">
    <label for="expiration_date" class="col-md-4 col-form-label text-md-right">Expiration Date:</label>

    <div class="col-md-6">
        <input id="expiration_date" type="date" class="form-control @error('expiration_date') is-invalid @enderror" name="expiration_date" value="{{ old('expiration_date', $lot->expiration_date ?? date('Y-m-d')) }}" placeholder="Expiration Date" required autofocus>

        @error('expiration_date')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>