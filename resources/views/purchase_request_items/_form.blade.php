{{-- Purchase Request Item --}}
<input type="hidden" name="purchaseRequestItem" id="purchaseRequestItem" value="@isset($purchaseRequestItem) {{ $purchaseRequestItem }} @endisset" />
{{-- Purchase Request Item --}}

{{-- Item --}}
@route('purchaseRequestItems.create')
<div class="form-group row">
    <label for="item_id" class="col-md-4 col-form-label text-md-right">Item:</label>

    <div class="col-md-6">
        <select name="item_id" class="form-control @error('item_id') is-invalid @enderror" id="item">
            @foreach ($items as $item)
                <option value="{{ $item->id }}" 
                    {{ isset($purchaseRequestItem) && $purchaseRequestItem->item_id == $item->id ? 'selected' : null }}
                >
                    {{ ucwords($item->name) }}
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
@endroute

@route('purchaseRequestItems.edit')
<div class="form-group row">
    <label for="item_id" class="col-md-4 col-form-label text-md-right">Item:</label>
    <label for="item_id" class="col-md-6 col-form-label text-right pr-7">{{ $purchaseRequestItem->item->name }}</label>
    <input type="hidden" id="item_id" value="{{ $purchaseRequestItem->item_id }}"/>
</div>
@endroute
{{-- Item --}}

@include('purchase_request_items._suppliers')

{{-- Discount Rate --}}
<div class="form-group row">
    <label for="discount_rate" class="col-md-4 col-form-label text-md-right">Discount Rate:</label>

    <div class="col-md-6">
        <input id="discount_rate" type="text" class="form-control text-right @error('discount_rate') is-invalid @enderror" name="discount_rate" value="{{ old('discount_rate', $purchaseRequestItem->discount_rate ?? null) }}" placeholder="Enter the discount rate.">

        @error('discount_rate')
            <span class="invalid-feedback mr-2" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Discount Rate --}}

{{-- Discount --}}
<div class="form-group row">
    <label for="discount" class="col-md-4 col-form-label text-md-right">Discount:</label>

    <div class="col-md-6">
        <input id="discount" type="text" class="form-control text-right @error('discount') is-invalid @enderror" name="discount" value="{{ old('discount', $purchaseRequestItem->discount ?? null) }}" placeholder="Enter the discount.">

        @error('discount')
            <span class="invalid-feedback mr-2" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Discount --}}

{{-- Discounted Price --}}
<div class="form-group row">
    <label for="discounted_price" class="col-md-4 col-form-label text-md-right">Discounted Price:</label>

    <div class="col-md-6">

        <input id="discounted_price" type="text" class="form-control text-right @error('discounted_price') is-invalid @enderror" name="discounted_price" value="{{ old('discounted_price', $purchaseRequestItem->discounted_price ?? null) }}" readonly>

        @error('discounted_price')
            <span class="invalid-feedback mr-2" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Discounted Price --}}

{{-- Quantity --}}
<div class="form-group row">
    <label for="quantity" class="col-md-4 col-form-label text-md-right">Quantity:</label>

    <div class="col-md-6">
        <input id="quantity" type="text" step=".01" min="0" class="form-control text-right @error('quantity') is-invalid @enderror" name="quantity" value="{{ old('quantity', $purchaseRequestItem->quantity ?? null) }}" placeholder="Enter the quantity." required>

        @error('quantity')
            <span class="invalid-feedback mr-2" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Quantity --}}

@push('scripts')
    <script>
        $(document).ready(function() {
            $('#item').select2({
                placeholder: 'Select an item.',
                width: 'resolve',
                dropdownAutoWidth: true,
            });
        });

        $('#item').on("select2:select", function (e) {
            let item = $('#item').select2().val();
            fetchSuppliers(item);
        });

        fetchSuppliers();

        function fetchSuppliers(item = null) {
            $.ajax({
                url:"{{ route('supplierItems.filterSuppliers') }}",
                method:"GET",
                data:{
                    item: item
                },
                success:function(data) {
                    $('#suppliers').html(data);
                }
            })
        }

        $(document).on('change paste keyup', '#discount_rate', function() {
            let price = $('#supplier option:selected').text().trim().split(" ").pop().replace(',', '');
            let discountRate = $('#discount_rate').val();
            let discount = +(price * discountRate / 100).toFixed(2);
            let discountedPrice = +(price - discount).toFixed(2);

            $('#discount').val(discount);
            $('#discounted_price').val(discountedPrice);
        });

        $(document).on('change paste keyup', '#discount', function() {
            let price = $('#supplier option:selected').text().trim().split(" ").pop().replace(',', '');
            let discount = $('#discount').val();
            let discountedPrice = +(price - discount).toFixed(2);
            let discountRate = +(((price - discountedPrice) / price) * 100).toFixed(2);

            $('#discount_rate').val(discountRate);
            $('#discounted_price').val(discountedPrice);
        });

    </script>
@endpush