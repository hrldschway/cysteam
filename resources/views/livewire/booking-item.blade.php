<div class="form-group row">
    <label for="booking_id" class="col-md-4 col-form-label text-md-right">Booking:</label>
    <label for="booking_id" class="col-md-6 col-form-label pr-7">
        @if (!$booking->customer->company)
            {{ $booking->customer->personnel_name }}
        @else
            ({{ $booking->customer->company }}) - {{ $booking->customer->personnel_name }}
        @endif
    </label>
    <input type="hidden" name="booking_id" value="{{ $booking->id }}">
</div>

<div class="form-group row">
    <label for="item_id" class="col-md-4 col-form-label text-md-right">Item:</label>
    <div class="col-md-6">
        <select wire:model="item" name="item_id" id="item_id" class="form-control searchable-select @error('item_id') is-invalid @enderror" data-placeholder="Select item.">
            @foreach($items as $item)
                <option value="{{ $item->id }}"
                    @if((isset($bookingItem) && $bookingItem->item_id == $item->id) 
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
{{-- {{ dd($itemPrice) }} --}}
<div class="form-group row">
    <label for="price" class="col-md-4 col-form-label text-md-right">Price:</label>

    <div class="col-md-6">

        <input wire:model="price" id="price" type="text" class="form-control text-right @error('price') is-invalid @enderror" name="price" value="{{ $itemPrice }}" readonly>

        @error('price')
            <span class="invalid-feedback mr-2" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

<div class="form-group row">
    <label for="quantity" class="col-md-4 col-form-label text-md-right">Quantity:</label>

    <div class="col-md-6">
        <input id="quantity" type="number" min="0" class="form-control @error('quantity') is-invalid @enderror" name="quantity" value="{{ old('quantity', $bookingItem->quantity ?? null) }}" placeholder="Quantity">

        @error('quantity')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<script>
    $(document).ready(function() {
            $('#item_id').select2();
            $('#item_id').on('change', function (e) {
                var data = $('#item_id').select2("val");
                @this.set('item', data);
            });
        });
</script>