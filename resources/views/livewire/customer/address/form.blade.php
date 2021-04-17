<div>
    {{-- Municipality --}}
    <div class="form-group row">
        <label for="municipality_id" class="col-md-4 col-form-label text-md-right">{{ __('Municipality:') }}</label>

        <div class="col-md-6 d-inline">
            <select wire:model="selectedMunicipality" name="municipality_id" class="form-control @error('municipality_id') is-invalid @enderror" id="municipality_id">
                <option value="">Select Municipality/City</option>
                @foreach ($municipalities as $municipality)
                    <option value="{{ $municipality->id }}">
                        {{ $municipality->name }}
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
        'municipalityId' => isset($customer) && $customer->municipality_id ? $customer->municipality_id : request()->municipalityId]) }}" class="btn-sm btn-light font-weight-bolder">
            <i class="icon-xl la la-plus"></i>
        </a>
    </div>
    {{-- Municipality --}}

    {{-- Barangay --}}
    @if (!is_null($selectedMunicipality))
    <div class="form-group row">
        <label for="barangay_id" class="col-md-4 col-form-label text-md-right">{{ __('Barangay:') }}</label>

        <div class="col-md-6 d-inline">
            <select name="barangay_id" class="form-control @error('barangay_id') is-invalid @enderror" id="barangay_id">
                <option value="" selected>Select Barangay</option>
                @foreach ($barangays as $barangay)
                    <option value="{{ $barangay->id }}" {{ (isset($customer) && $customer->barangay_id == $barangay->id ? 'selected' : null) }}>
                        {{ $barangay->name }}
                    </option>
                @endforeach
            </select>

            @error('barangay_id')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <a href="{{ route('barangays.create', [request()->from, 
        'municipalityId' => isset($customer) && $customer->barangay_id ? $customer->barangay_id : request()->barangayId]) }}" class="btn-sm btn-light font-weight-bolder">
            <i class="icon-xl la la-plus"></i>
        </a>
    </div>
    @endif
    {{-- Barangay --}}
</div>
