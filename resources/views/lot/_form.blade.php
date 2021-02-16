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
    <label class="col-md-4 col-form-label text-md-right">Expiration Date:</label>
    <div class="col-md-6">
        <div class="input-group date">
            <input type="text" class="form-control datepicker" name="expiration_date" value="{{ old('expiration_date', isset($lot) ? date('m/d/Y', strtotime($lot->expiration_date)) : date('m/d/Y')) }}" readonly placeholder="Select date"/>
            <div class="input-group-append">
                <span class="input-group-text">
                    <i class="la la-calendar-check-o"></i>
                </span>
            </div>
            
            @error('expiration_date')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
</div>