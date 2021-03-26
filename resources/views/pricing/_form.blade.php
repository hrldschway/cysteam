{{-- Name --}}
<div class="form-group row">
    <label for="name" class="col-md-4 col-form-label text-md-right">Name:</label>

    <div class="col-md-6">
        <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $pricing->name ?? null) }}" placeholder="Enter name." autofocus>

        @error('name')
            <span class="invalid-feedback mr-2" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Name --}}

{{-- Description --}}
<div class="form-group row">
    <label for="description" class="col-md-4 col-form-label text-md-right">Description:</label>

    <div class="col-md-6">
        <textarea id="description" placeholder="Enter description." class="form-control @error('description') is-invalid @enderror" rows="3" name="description">{{ old('description', $pricing->description ?? null) }}</textarea>

        @error('description')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Description --}}

{{-- Discount Rate --}}
<div class="form-group row">
    <label for="discount_rate" class="col-md-4 col-form-label text-md-right">Discount Rate:</label>

    <div class="col-md-6">
        <div class="input-group">
            <input type="text" placeholder="Enter discount rate." 
                class="form-control text-right @error('discount_rate') is-invalid @enderror" 
                name="discount_rate" value="{{ old('discount_rate', $pricing->discount_rate ?? null) }}"/>

            <div class="input-group-append">
                <span class="input-group-text">%</span>
            </div>

            @error('discount_rate')
                <span class="invalid-feedback mr-2" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
</div>
{{-- Discount Rate --}}