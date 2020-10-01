<div class="form-group row">
    <label for="name" class="col-md-4 col-form-label text-md-right">Name:</label>

    <div class="col-md-6">
        <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $medicine->name ?? null) }}" placeholder="Name" required autofocus>

        @error('name')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="generic_name" class="col-md-4 col-form-label text-md-right">Generic Name:</label>

    <div class="col-md-6">
        <input id="generic_name" type="text" class="form-control @error('generic_name') is-invalid @enderror" name="generic_name" value="{{ old('generic_name', $medicine->generic_name ?? null) }}" placeholder="Generic Name" required autofocus>

        @error('generic_name')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="effects" class="col-md-4 col-form-label text-md-right">Effects:</label>

    <div class="col-md-6">
        <input id="effects" type="text" class="form-control @error('effects') is-invalid @enderror" name="effects" value="{{ old('effects', $medicine->effects ?? null) }}" placeholder="Effects" required autofocus>

        @error('effects')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="is_prescribed" class="col-md-4 col-form-label text-md-right">Prescribed:</label>

    <div class="col-md-1">
        @if(isset($medicine))
            <input id="is_prescribed" type="checkbox" class="form-control" name="is_prescribed" @if(old('is_prescribed', $medicine->is_prescribed)) checked @endif>
        @else
            <input id="is_prescribed" type="checkbox" class="form-control" name="is_prescribed" >
        @endif
        
    </div>
</div>