<div>
    @foreach($cartItem->sizes as $key => $size)
        <div class="form-group row size-wrapper">
            <label for="adjust_quantity" class="col-md-4 col-form-label text-md-right">
                <a href="{{ route('sizes.show', $size->id) }}" target="_blank">{{ $size->name }}:</a>
            </label>
            <div class="col-md-7">
                <input type="hidden" class="availableQty" value="{{ $size->pivot->total * $size->quantity }}" />
                <input type="hidden" name="sizes[{{ $size->id }}]" class="size_id" value="{{ $size->pivot->id }}" />
                <input name="adjust_size_quantity[{{ $size->id }}]" type="text" class="form-control 
                    decimal-input @error('adjust_size_quantity.' . $size->id) is-invalid @enderror"
                    value="{{ old('adjust_size_quantity.' . $size->id) }}" 
                    placeholder="Type the number of quantity you want to return." />
                <i class="text-muted text-sm">Available Quantity is {{ $size->pivot->total * $size->quantity }}</i>

                @error('adjust_size_quantity.' . $size->id)
                    <span class="invalid-feedback" role="alert">
                        <strong class="invalid-message">
                            {{ $message }}
                        </strong>
                    </span>
                @enderror
            </div>
        </div>
    @endforeach 

    @if ($cartItem->quantity_by_piece)
        <div class="form-group row size-wrapper">
            <label for="adjust_pcs_quantity" class="col-md-4 col-form-label text-md-right">Piece:</label>

            <div class="col-md-7">
                <input type="hidden" name="quantity" class="availableQty" value="{{ $cartItem->quantity_by_piece }}" />
                <input name="adjust_pcs_quantity" type="text" class="form-control decimal-input 
                    @error('adjust_pcs_quantity') is-invalid @enderror" value="{{ old('adjust_pcs_quantity') }}" 
                    placeholder="Type the number of quantity you want to return." />
                <i class="text-muted text-sm">Available Quantity is {{ $cartItem->quantity_by_piece }}</i>

                @error('adjust_pcs_quantity')
                    <span class="invalid-feedback" role="alert">
                        <strong class="invalid-message">
                            {{ $message }}
                        </strong>
                    </span>
                @enderror
            </div>
        </div>
    @endif
</div>