<div class="form-group row">
    <label for="name" class="col-md-4 col-form-label text-md-right">Subinventory Name:</label>

    <div class="col-md-6">
        <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $subInventory->name ?? null) }}" placeholder="Subinventory Name" required autofocus>

        @error('name')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>