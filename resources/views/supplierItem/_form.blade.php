{{-- Item --}}
<div class="form-group row">
    <label for="item" class="col-md-4 col-form-label text-md-right">Item:</label>
        <div class="col-md-6">
            <select name="item_id" class="form-control @error('item_id') is-invalid @enderror" id="item_id" @if(Session::has('fromModelId')) {{ 'disabled' }} @endif>
                @foreach($items as $item)
                    <option value="{{ $item->id }}" 
                        @if((isset($supplierItem) && $supplierItem->item_id == $item->id) 
                        || (request()->itemId && request()->itemId == $item->id))
                        selected="selected" 
                        @endif>
                        {{ ucwords($item->name) }} @if ($item->brand) - ({{ $item->brand->name ?? "" }}) @endif
                    </option>
                @endforeach
            </select>

            @error('item_id')
                <span class="invalid-feedback" role="alert">
                    <strong>{{ $message }}</strong>
                </span>
            @enderror
        </div>

        <a href="{{ route('items.create', ['from' => url()->current()]) }}" class="btn-sm btn-light font-weight-bolder">
            <i class="icon-xl la la-plus"></i>
        </a>
</div>
{{-- Item --}}

{{-- Price --}}
<div class="form-group row">
    <label for="price" class="col-md-4 col-form-label text-md-right">Price:</label>

    <div class="col-md-6">
        <input type="text" placeholder="Enter price." class="form-control text-right @error('price') is-invalid @enderror" name="price" value="{{ old('price', $supplierItem->price ?? null) }}" required/>
        @error('price')
            <span class="invalid-feedback ml-4" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Price --}}

{{-- Discount Rate --}}
<div class="form-group row">
    <label for="discount_rate" class="col-md-4 col-form-label text-md-right">Discount Rate:</label>

    <div class="col-md-6">
        <input type="text" placeholder="Enter discount rate." class="form-control text-right @error('discount_rate') is-invalid @enderror" name="discount_rate" value="{{ old('discount_rate', $supplierItem->discount_rate ?? null) }}" required/>
        @error('discount_rate')
            <span class="invalid-feedback ml-4" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Discount Rate --}}

{{-- Remarks --}}
<div class="form-group row">
    <label for="remarks" class="col-md-4 col-form-label text-md-right">Remarks:</label>

    <div class="col-md-6">
    <textarea id="remarks" placeholder="Enter remarks." class="form-control @error('remarks') is-invalid @enderror" rows="3" name="remarks" required>{{ old('remarks', $supplierItem->remarks ?? null) }}</textarea>
    @error('remarks')
        <span class="invalid-feedback ml-4" role="alert">
            <strong>{{ $message }}</strong>
        </span>
    @enderror
    </div>
</div>
{{-- Remarks --}}

<script>
    $(document).ready(function() {
        $('#item_id').select2({
            placeholder: 'Select an item.',
            width: 'resolve',
            dropdownAutoWidth: true,
        });
    });
</script>