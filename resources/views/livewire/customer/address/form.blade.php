<div>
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
</div>