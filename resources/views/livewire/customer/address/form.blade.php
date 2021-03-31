<div>
    {{-- Municipality --}}
    <div class="form-group row">
        <label for="municipality_id" class="col-md-4 col-form-label text-md-right">{{ __('Municipality:') }}</label>

        <div class="col-md-6 d-inline">
            <select wire:model="selectedMunicipality" name="municipality_id" class="form-control @error('municipality_id') is-invalid @enderror" id="municipality_id">
                <option value="{{ null }}">Select Municipality</option>
                @foreach ($municipalities as $municipality)
                    <option value="{{ $municipality->id }}">
                        {{ $municipality->name }}
                    </option>

                    {{-- <option value="{{ $municipality->id }}" 
                        @if((isset($customer) && $customer->municipality_id == $municipality->id)
                        || (request()->municipalityId && request()->municipalityId == $municipality->id))
                        selected="selected"
                        @endif>
                        {{ ucwords($municipality->name) }}
                    </option> --}}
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
                <select wire:model="selectedBarangay"  name="barangay_id" class="form-control @error('barangay_id') is-invalid @enderror" id="barangay_id">
                    <option val="">Select Barangay</option>
                    @foreach ($barangays as $barangay)
                        <option value="{{ $barangay->id }}">
                            {{ $barangay->name }}
                        </option>

                        {{-- <option value="{{ $barangay->id }}" 
                            @if((isset($customer) && $customer->barangay_id == $barangay->id)
                            || (request()->barangayId && request()->barangayId == $barangay->id))
                            selected="selected"
                            @endif>
                            {{ ucwords($barangay->name) }}
                        </option> --}}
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


{{-- <div>
    <div class="form-group row">
        <label for="region" class="col-md-4 col-form-label text-md-right">Region:</label>
    
        <div class="col-md-6">
            <select wire:model="selectedRegion" name="region" class="form-control">
                <option value="" selected>Choose Region</option>
                @foreach ($regions as $key => $region)
                    <option value="{{ $key }}">{{ $region['region_name'] }}</option>
                @endforeach
            </select>
    
            @error('region')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
             @enderror
        </div>
    </div>
    
    @if (!is_null($selectedRegion))
        <div class="form-group row">
            <label for="province" class="col-md-4 col-form-label text-md-right">Province:</label>

            <div class="col-md-6">
                <select wire:model="selectedProvince" name="province" class="form-control">
                    <option value="" selected>Choose Province</option>
                    @foreach ($provinces as $key => $province)
                        <option value="{{ $key }}">{{ $key }}</option>
                    @endforeach
                </select>

                @error('province')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
        </div>
    @endif

    @if (!is_null($selectedProvince))
        <div class="form-group row">
            <label for="municipality" class="col-md-4 col-form-label text-md-right">City/Municipality:</label>

            <div class="col-md-6">
                <select wire:model="selectedMunicipality" name="municipality" class="form-control">
                    <option value="" selected>Choose City/Municipality</option>
                    @foreach ($municipalities as $key => $municipality)
                        <option value="{{ $key }}">{{ $key }}</option>
                    @endforeach
                </select>

                @error('municipality')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
        </div>
    @endif

    @if (!is_null($selectedMunicipality))
        <div class="form-group row">
            <label for="barangay" class="col-md-4 col-form-label text-md-right">Barangay:</label>

            <div class="col-md-6">
                <select name="barangay" class="form-control">
                    <option value="" selected>Choose Barangay</option>
                    @foreach ($barangays as $barangay)
                        <option value="{{ $barangay }}" {{ (isset($customer) && $customer->barangay == $barangay ? 'selected' : null) }}>{{ $barangay }}</option>
                    @endforeach
                </select>

                @error('barangay')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
        </div>
    @endif
</div> --}}