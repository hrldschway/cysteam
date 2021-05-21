{{-- Municipality --}}
<div class="form-group row">
    <label for="name" class="col-md-4 col-form-label text-md-right">Municipality:</label>

    <div class="col-md-6">
        <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $municipality->name ?? null) }}" placeholder="Municipality" autofocus>

        @error('name')
            <span class="invalid-feedback mr-2" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Municipality --}}