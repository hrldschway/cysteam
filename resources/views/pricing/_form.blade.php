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

{{-- Item Discount Rate --}}
<div class="form-group row">
    <label for="discount_rate" class="col-md-4 col-form-label text-md-right">Item Discount Rate:</label>

    <div class="col-md-6">
        <div class="input-group">
            <input type="text" placeholder="Enter item discount rate." 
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
{{-- Item Discount Rate --}}

{{-- Sales Discount Rate --}}
<div class="form-group row">
    <label for="sales_discount" class="col-md-4 col-form-label text-md-right">Sales Discount Rate:</label>

    <div class="col-md-6">
        <div class="input-group">
            <input type="text" placeholder="Enter sales discount rate." 
                class="form-control text-right @error('sales_discount') is-invalid @enderror" 
                name="sales_discount" value="{{ old('sales_discount', $pricing->sales_discount ?? null) }}"/>

            <div class="input-group-append">
                <span class="input-group-text">%</span>
            </div>

            @error('sales_discount')
                <span class="invalid-feedback mr-2" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
</div>
{{-- Sales Discount Rate --}}

{{-- Sales Fixed Discount --}}
<div class="form-group row">
    <label for="discount" class="col-md-4 col-form-label text-md-right">Sales Fixed Discount:</label>
    <div class="col-md-6">
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text">₱</span>
            </div>
            
            <input type="text" placeholder="Enter sales fixed discount." 
                class="form-control text-right @error('fixed_discount') is-invalid @enderror" 
                name="fixed_discount" value="{{ old('fixed_discount', $pricing->fixed_discount ?? null) }}">
                
            @error('fixed_discount')
                <span class="invalid-feedback ml-4" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>
    </div>
</div>
{{-- Sales Fixed Discount --}}


<div class="form-group row">
    <label for="is_percentage" class="col-md-4 text-md-right">Use Sales Discount Rate:</label>

    <div class="col-md-6">
        <label class="checkbox">
            <input type="hidden" name="is_percentage" value="0">
            <input type="checkbox" id="is_percentage" name="is_percentage" value="1"
                @if(old('is_percentage', $pricing->is_percentage ?? 1)) checked @endif >
            <span></span>
        </label>
        @error('is_percentage')
            <span class="invalid-feedback ml-4" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>