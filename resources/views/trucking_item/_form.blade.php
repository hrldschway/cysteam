<div class="form-group row">
    <label for="trucking_id" class="col-md-4 col-form-label text-md-right">Trucking:</label>
    <label for="trucking_id" class="col-md-6 col-form-label pr-7">{{ $trucking->name }}</label>
    <input type="hidden" name="trucking_id" value="{{ $trucking->id }}">
</div>

<div class="form-group row">
    <label for="item_id" class="col-md-4 col-form-label text-md-right">Item:</label>
    <div class="col-md-6">
        <select name="item_id" class="form-control searchable-select @error('item_id') is-invalid @enderror" data-placeholder="Select item.">
            @foreach($items as $item)
                <option value="{{ $item->id }}" 
                    {{-- @if((request('itemId') && request('itemId') == $item->id))
                        selected="selected"
                    @endif> --}}
                    @if((isset($truckingItem) && $truckingItem->item_id == $item->id) 
                            || (request('itemId') && request('itemId') == $item->id)
                            || (session('itemId') && session('itemId') == $item->id))
                            selected="selected" 
                        @endif>
                    {{ $item->name }}
                </option>
            @endforeach
        </select>

        @error('item_id')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="quantity" class="col-md-4 col-form-label text-md-right">Quantity:</label>

    <div class="col-md-6">
        <input id="quantity" type="number" min="0" class="form-control @error('quantity') is-invalid @enderror" name="quantity" value="{{ old('quantity', $truckingItem->quantity ?? null) }}" placeholder="Quantity" required>

        @error('quantity')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>