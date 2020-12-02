{{-- Name --}}
<div class="form-group row">
    <label for="name" class="col-md-4 col-form-label text-md-right">Name:</label>
    
    <div class="col-md-6">
        <input type="text" placeholder="Enter name." class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $municipality->name ?? null) }}" required/>
        
        @error('name')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Name --}}

{{-- Address --}}
<div class="form-group row">
    <label for="address" class="col-md-4 col-form-label text-md-right">Address:</label>

    <div class="col-md-6">
        <textarea id="address" class="form-control @error('address') is-invalid @enderror" rows="3" name="address" placeholder="Enter address." required>{{ old('address', $municipality->address ?? null) }}</textarea>
        
        @error('address')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Address --}}