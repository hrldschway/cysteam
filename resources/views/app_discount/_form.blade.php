<div class="form-group row">
    <label for="name" class="col-md-4 col-form-label text-md-right">Name:</label>

    <div class="col-md-6">
        <input id="name" placeholder="Enter name" class="form-control @error('name') is-invalid @enderror" rows="3" name="name" autofocus value="{{ old('name', $appDiscount->name ?? null) }}"> 
        
        @error('name')
            <span class="invalid-feedback ml-4" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="discount" class="col-md-4 col-form-label text-md-right">Discount:</label>

    <div class="col-md-6">
        <input id="discount" type="discount" class="form-control @error('discount') is-invalid @enderror" name="discount" value="{{ old('discount', $appDiscount->discount ?? null) }}"  placeholder="Discount">

        @error('discount')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="is_percentage" class="col-md-4 text-md-right">Percentage:</label>

    <div class="col-md-6">
        <label class="checkbox">
            <input type="hidden" name="is_percentage" value="0">
            <input type="checkbox" id="is_percentage" name="is_percentage" value="1"
            @if(old('is_percentage', $appDiscount->is_percentage ?? 1)) checked @endif >
            <span></span>
        </label>
        @error('is_percentage')
            <span class="invalid-feedback ml-4" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="type" class="col-md-4 col-form-label text-md-right">Type:</label>

    <div class="col-md-6">
        <select name="type" class="form-control searchable-select" id="type" data-placeholder="Select a Type.">
            @foreach ($discountTypes as $discountType)
                <option value="{{ $discountType }}" {{ (isset($appDiscount) && $appDiscount->type == $discountType ? 'selected' : null) }}>{{ ucwords($discountType) }}</option>
            @endforeach
        </select>

        @error('type')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>