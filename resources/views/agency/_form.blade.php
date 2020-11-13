<div class="form-group row">
    <label for="municipality_id" class="col-md-4 col-form-label text-md-right">Municipality:</label>

    <div class="col-md-6">
        <select name="municipality_id" class="form-control @error('municipality_id') is-invalid @enderror" id="municipality_id">
            @foreach ($municipalities as $municipality)
                <option value="{{ $municipality->id }}" {{ (isset($agency) && $agency->municipality_id == $municipality->id ? 'selected' : null) }}>{{ ucwords($municipality->name) }}</option>
            @endforeach
        </select>

        @error('municipality_id')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
    <a href="{{ route('municipalities.create', ['from' => url()->current()]) }}" class="btn-sm btn-light font-weight-bolder">
        <i class="icon-xl la la-plus"></i>
    </a>
</div>

<div class="form-group row">
    <label for="name" class="col-md-4 col-form-label text-md-right">Agency Name:</label>

    <div class="col-md-6">
        <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $agency->name ?? null) }}" placeholder="Agency Name" required autofocus>
        @error('name')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="address" class="col-md-4 col-form-label text-md-right">Address:</label>

    <div class="col-md-6">
        <input id="address" type="text" class="form-control @error('address') is-invalid @enderror" name="address" value="{{ old('address', $agency->address ?? null) }}" placeholder="Address" required autofocus>
        @error('address')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
