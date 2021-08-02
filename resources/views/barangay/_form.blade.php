{{-- Municipality --}}
<div class="form-group row">
    <label for="municipality_id" class="col-md-4 col-form-label text-md-right">Municipality:</label>

    <div class="col-md-6 d-inline">
        <select name="municipality_id" class="form-control searchable-select @error('municipality_id') is-invalid @enderror" id="municipality_id" data-placeholder="Select municipality">
            <option val=""></option>
            @foreach ($municipalities as $municipality)
                <option value="{{ $municipality->id }}" 
                    @if((isset($barangay) && $barangay->municipality_id == $municipality->id)
                    || (request()->municipalityId && request()->municipalityId == $municipality->id))
                    selected="selected"
                    @endif>
                    {{ ucwords($municipality->name) }}
                </option>
            @endforeach
        </select>

        @error('municipality_id')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

    <a href="{{ route('municipalities.create', [request()->from, 
    'municipalityId' => isset($barangay) && $barangay->municipality_id ? $barangay->municipality_id : request()->municipalityId]) }}" class="btn-sm btn-light">
        <i class="icon-xl la la-plus"></i>
    </a>
</div>
{{-- Municipality --}}

{{-- Barangay --}}
<div class="form-group row">
    <label for="name" class="col-md-4 col-form-label text-md-right">Barangay:</label>

    <div class="col-md-6">
        <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $barangay->name ?? null) }}" placeholder="Barangay" autofocus>

        @error('name')
            <span class="invalid-feedback mr-2" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Barangay --}}