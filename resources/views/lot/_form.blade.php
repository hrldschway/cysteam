<div class="form-group row">
    <label for="lot_number" class="col-md-4 col-form-label text-md-right">Lot Number:</label>

    <div class="col-md-6">
        <input id="lot_number" class="form-control @error('lot number') is-invalid @enderror"  type="text" name="lot_number"  placeholder="Lot Number" required autofocus>
    </div>
</div>
<div class="form-group row">
    <label for="expiration_date" class="col-md-4 col-form-label text-md-right">Expiration Date:</label>

    <div class="col-md-6">
        <input id="expiration_date" class="form-control @error('lot number') is-invalid @enderror" type="date" name="expiration_date" placeholder="Purchase Date" required autofocus>
    </div>
</div>