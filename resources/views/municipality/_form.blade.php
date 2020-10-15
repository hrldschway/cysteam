
<div class="card-body">
    <div class="form-group">
        <label>Name <span class="text-danger">*</span></label>
        <input type="text" placeholder="Enter municipality name" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $municipality->name ?? null) }}" required/>
        
        @error('name')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
    <div class="form-group mb-1">
        <label for="address">Address <span class="text-danger">*</span></label>
        <textarea id="address" class="form-control @error('address') is-invalid @enderror" id="address" rows="3" name="address" required>{{ old('address', $municipality->address ?? null) }}</textarea>
        
        @error('address')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>