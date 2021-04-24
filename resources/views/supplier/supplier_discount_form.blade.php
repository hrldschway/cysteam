<div class="form-group row">
    <label for="supplier" class="col-md-4 col-form-label text-md-right">Supplier:</label>

        <div class="input-group ml-4" style="width: 46.5%">
            <div class="input-group-text form-control rounded text-truncate">
                {{ $supplier->name }}
            </div>
            <input type="hidden" name="supplier_id" value="{{ $supplier->id }}">
        </div>
    @error('supplier_id')
        <span class="invalid-feedback" role="alert">
            <strong>{{ $message }}</strong>
        </span>
    @enderror
</div>

<div class="form-group row">
    <label for="discount" class="col-md-4 col-form-label text-md-right">Discount:</label>

    <div class="col-md-6">
        <input id="discount" type="discount" class="form-control @error('discount') is-invalid @enderror" name="discount" value="{{ old('discount', $supplierDiscount->discount ?? null) }}"  placeholder="Discount" autofocus>

        @error('discount')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="description" class="col-md-4 col-form-label text-md-right">Description:</label>

    <div class="col-md-6">
        <textarea id="description" placeholder="Enter Description" class="form-control @error('description') is-invalid @enderror" rows="3" name="description">{{ old('description', $supplierDiscount->description ?? null) }}</textarea>
        
        @error('description')
            <span class="invalid-feedback ml-4" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="is_percentage" class="col-md-4 text-md-right">Percentage:</label>

    <div class="col-md-6">
        <label class="checkbox">
            <input type="checkbox" id="is_percentage" name="is_percentage" @if($supplierDiscount->is_percentage == 1) value="0" @else value="1" @endif
            {{  ($supplierDiscount->is_percentage == 0 ? ' checked' : '') }}>
            <span></span>
        </label>
        @error('is_percentage')
            <span class="invalid-feedback ml-4" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

{{-- <div class="form-group row">
    <label for="is_percentage" class="col-md-4 col-form-label text-md-right">Percentage:</label>

    <div class="col-md-6">
        <input id="is_percentage" type="text" class="form-control @error('is_percentage') is-invalid @enderror" name="is_percentage" value="{{ old('is_percentage', $supplierDiscount->is_percentage ?? null) }}"  placeholder="" autofocus> --}}
        {{-- <label class="switch mt-1">
            <input id="is_percentage" type="checkbox" class="form-control @error('is_percentage') is-invalid @enderror" name="is_percentage" value="{{ old('is_percentage', $supplierDiscount->is_percentage ?? null) }}">
            <span class="slider round"></span>
          </label> --}}

        {{-- @error('is_percentage')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div> --}}

{{-- @livewire('supplier-discounts.checkbox', ['supplierDiscountId' => $supplierDiscount->id]) --}}
