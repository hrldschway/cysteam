<div class="form-group row">
    <label for="item_id" class="col-md-4 col-form-label text-md-right">Item:</label>
    <label for="item_id" class="col-md-6 col-form-label text-right pr-7">{{ $purchaseOrderItem->item->name }}</label>
</div>

<div class="form-group row">
    <label for="price" class="col-md-4 col-form-label text-md-right">Price:</label>
    <div class="col-md-6">
        <input type="text" id="price" class="form-control text-right @error('price') is-invalid @enderror" name="price" value="{{ old('price', $purchaseOrderItem->price) }}" placeholder="Price" autofocus>

        @error('price')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row">
    <label for="discount_rate" class="col-md-4 col-form-label text-md-right">Discount Rate:</label>
    <div class="col-md-6">
        <input type="text" id="discount_rate" class="form-control text-right @error('price') is-invalid @enderror" name="discount_rate" value="{{ old('discount_rate', $purchaseOrderItem->discount_rate) }}" placeholder="Discount Rate" autofocus>

        @error('discount_rate')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row">
    <label for="discount" class="col-md-4 col-form-label text-md-right">Discount:</label>
    <div class="col-md-6">
        <input type="text" id="discount" class="form-control text-right @error('discount') is-invalid @enderror" name="discount" value="{{ old('discount', $purchaseOrderItem->discount) }}" placeholder="Discount" autofocus>

        @error('discount')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row">
    <label for="discounted_price" class="col-md-4 col-form-label text-md-right">Discounted Price:</label>
    <div class="col-md-6">
        <input type="text" id="discounted_price" class="form-control text-right @error('discounted_price') is-invalid @enderror" name="discounted_price" value="{{ old('discounted_price', $purchaseOrderItem->discounted_price) }}" placeholder="Discount Price" readonly>

        @error('discounted_price')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
         @enderror
    </div>
</div>

<div class="form-group row">
    <label for="quantity" class="col-md-4 col-form-label text-md-right">Quantity:</label>
    <div class="col-md-6">
        <input type="text" id="quantity" class="form-control text-right @error('quantity') is-invalid @enderror" name="quantity" value="{{ old('quantity', $purchaseOrderItem->quantity) }}" placeholder="Quantity" autofocus>

        @error('quantity')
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
            let discount = $('#discount').val();
            let discountedPrice = +(price - discount).toFixed(2);

            $('#discounted_price').val(discountedPrice);
        });

        $(document).on('change paste keyup', '#discount_rate', function() {
            let price = $('#price').val();
            let discountRate = $('#discount_rate').val();
            let discount = +(price * discountRate / 100).toFixed(2);
            let discountedPrice = +(price - discount).toFixed(2);

            $('#discount').val(discount);
            $('#discounted_price').val(discountedPrice);
        });

        $(document).on('change paste keyup', '#discount', function() {
            let price = $('#price').val();
            let discount = $('#discount').val();
            let discountedPrice = +(price - discount).toFixed(2);
            let discountRate = +(((price - discountedPrice) / price) * 100).toFixed(2);

            $('#discount_rate').val(discountRate);
            $('#discounted_price').val(discountedPrice);
        });

    </script>
@endpush