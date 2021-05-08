<input type="hidden" name="adjustment_request_id" value="{{ $adjustmentRequest->id }}">
<input type="hidden" name="item_type" value="CartItem">

<div class="form-group row">
    <label for="item_id" class="col-md-4 col-form-label text-md-right">Item:</label>
    <div class="col-md-6">
        <select name="item_id" class="form-control clearable-searchable-select text-truncate @error('item_id') is-invalid @enderror" data-placeholder="Select item type." style="max-width: 400px">
            @foreach($items as $item)
                <option value="{{ $item->item->id }}">
                    {{ $item->item->name }}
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
        <input id="quantity" type="text" class="form-control @error('quantity') is-invalid @enderror" name="quantity" value="{{ old('quantity', $adjustmentRequestItem->quantity ?? null) }}" placeholder="Quantity" required >

        @error('quantity')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row">
    <label for="price" class="col-md-4 col-form-label text-md-right">Price:</label>

    <div class="col-md-6">
        <input id="price" type="text" class="form-control @error('price') is-invalid @enderror" name="price" value="{{ old('price', $adjustmentRequestItem->price ?? null) }}" placeholder="Price" required >

        @error('price')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row">
    <label for="amount" class="col-md-4 col-form-label text-md-right">Total Amount:</label>

    <div class="col-md-6">
        <input id="amount" type="text" class="form-control @error('amount') is-invalid @enderror" name="amount" value="{{ old('amount', $adjustmentRequestItem->quantity ?? null) }}" placeholder="Amount" readonly>

        @error('amount')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row">
    <label for="description" class="col-md-4 col-form-label text-md-right">Description:</label>

    <div class="col-md-6">
        <textarea id="description" placeholder="Enter description" class="form-control @error('description') is-invalid @enderror" rows="3" name="description">{{ old('description', $adjustmentRequestItem->description ?? null) }}</textarea>

        @error('description')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>

@push('scripts')
    <script>
        $(document).on('change paste keyup', '#price', function() {
            let price = $('#price').val();
            let quantity = $('#quantity').val();
            let amount = +(quantity * price).toFixed(2);

            $('#amount').val(amount);
        });
        
        $(document).on('change paste keyup', '#quantity', function() {
            let quantity = $('#quantity').val();
            let price = $('#price').val();
            let amount = +(quantity * price).toFixed(2);

            $('#amount').val(amount);
        });
    </script>
@endpush