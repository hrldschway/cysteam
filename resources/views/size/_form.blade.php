{{-- Name --}}
<div class="form-group row">
    <label for="name" class="col-md-4 col-form-label text-md-right">Name:</label>

    <div class="col-md-6">
        <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $size->name ?? null) }}" placeholder="Enter name." autofocus>

        @error('name')
            <span class="invalid-feedback mr-2" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Name --}}

{{-- Unit Of Measurement --}}
<div class="form-group row">
    <label for="unit_of_measurement" class="col-md-4 col-form-label text-md-right">Unit Of Measurement:</label>

    <div class="col-md-6">
        <select name="unit_of_measurement" id="unit_of_measurement" data-placeholder="Select unit of measurement."
            class="searchable-select form-control w-100 @error('unit_of_measurement') is-invalid @enderror">
            <option val=""></option>
            @foreach ($unitOfMeasurements as $unitOfMeasurement)
                <option value="{{ $unitOfMeasurement }}" {{ (isset($size) && $size->unit_of_measurement == $unitOfMeasurement ? 'selected' : null) }}>{{ str_replace('_', ' ', App\Enums\UnitOfMeasurement::getKey($unitOfMeasurement)) }} - ({{ ucwords($unitOfMeasurement) }})</option>
            @endforeach
        </select>

        @error('unit_of_measurement')
            <span class="invalid-feedback ml-4" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Unit Of Measurement --}}

{{-- Quantity --}}
<div class="form-group row">
    <label for="quantity" class="col-md-4 col-form-label text-md-right">Quantity:</label>

    <div class="col-md-6">
        <input id="quantity" type="text" class="form-control @error('quantity') is-invalid @enderror" name="quantity" value="{{ old('quantity', $size->quantity ?? null) }}" placeholder="Enter quantity." autofocus>

        @error('quantity')
            <span class="invalid-feedback mr-2" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Quantity --}}