
<div class="card-body">
    <div class="form-group">
        <label>Name <span class="text-danger">*</span></label>
        @error('name')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
        <input type="text" placeholder="Enter municipality name" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $municipality->name ?? null) }}" required/>
    </div>
    <div class="form-group mb-1">
        <label for="address">Address <span class="text-danger">*</span></label>
        @error('address')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
        <textarea id="address" class="form-control @error('address') is-invalid @enderror" id="address" rows="3" name="address" required>{{ old('address', $municipality->address ?? null) }}</textarea>
    </div>
</div>