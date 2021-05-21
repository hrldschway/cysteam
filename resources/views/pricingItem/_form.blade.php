{{-- Item --}}
<div class="form-group row">
    <label for="item" class="col-md-4 col-form-label text-md-right">Item:</label>
    <div class="col-md-6">
        @if(isset($pricingItem) && $pricingItem->item)
            <div class="input-group">
                <div class="input-group-text form-control">{{ $pricingItem->item->name }}</div>
                <input type="hidden" name="item_id" value="{{ $pricingItem->item->id }}">
            </div>
        @else
            <select name="item_id" class="form-control @error('item_id') is-invalid @enderror" id="item_id">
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
        @endif

        @error('item_id')
            <span class="invalid-feedback" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Item --}}

{{-- Original Item Price --}}
<div class="form-group row">
    <label for="price" class="col-md-4 col-form-label text-md-right">Original Item Price:</label>

    <div class="col-md-6">
        <div class="input-group">
            <div class="form-control-plaintext text-right">
                <span id="item_price"></span>
                <input id="item_price_input" type="hidden" name="item_price_input"></span>
            </div>
        </div>
    </div>
</div>
{{-- Original Item Price --}}

{{-- Discount Rate --}}
<div class="form-group row">
    <label for="discount_rate" class="col-md-4 col-form-label text-md-right">Discount Rate:</label>

    <div class="col-md-6">
        <div class="input-group">
            <input id="discount_rate" type="text" placeholder="Enter discount rate." 
                class="form-control text-right @error('discount_rate') is-invalid @enderror" 
                name="discount_rate" value="{{ old('discount_rate', $pricingItem->discount_rate ?? null) }}"/>

            <div class="input-group-append">
                <span class="input-group-text">%</span>
            </div>
        </div>

        @error('discount_rate')
            <span class="invalid-feedback ml-4" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror

        <span id="discount_rate_validation" class="text-danger ml-4 font-weight-bold" role="alert"></span>
    </div>
</div>
{{-- Discount Rate --}}

{{-- Discount --}}
<div class="form-group row">
    <label for="price" class="col-md-4 col-form-label text-md-right">Discount:</label>

    <div class="col-md-6">
        <div class="input-group">
            <div class="form-control-plaintext text-right">
                <span id="discount">@money($pricingItem->discount ?? 0, 'PHP')</span>
                <input id="discount_input" type="hidden" name="discount" />
            </div>
        </div>
    </div>
</div>
{{-- Discount --}}

<script>
    $(document).ready(function() {
        $('#item_id').select2({
            placeholder: 'Select an item.',
            width: 'resolve',
            dropdownAutoWidth: true,
        });

        $('#item_id').on("select2:select", function (e) {
            let item = $('#item_id').select2().val();
            fetchItemPrice(item);
        });

        $(document).on('change paste keyup', '#discount_rate', function() {
            if(/^\d+$/.test($('#discount_rate').val()) && $('#discount_rate').val() <= 100) {
                calculateDiscount();
                $('#discount_rate_validation').text('');
            } else {
                $('#discount_rate_validation').text('Invalid discount rate value.');
            }
        });
        
        fetchItemPrice("{{ (isset($pricingItem) && $pricingItem->item_id) ? $pricingItem->item_id : null }}");

        function calculateDiscount()
        {
            let discount = (($('#discount_rate').val() * $('#item_price_input').val()) / 100) || 0;
            $('#discount').text('₱' + discount.toFixed(2));
            $('#discount_input').val(discount);
        }

        function fetchItemPrice(item = null) {
            if(!item) {
                item = $('#item_id').select2().val();
            }
            $.ajax({
                url:"{{ route('pricingItems.fetchItemPrice', $pricing->id) }}",
                method:"GET",
                data:{
                    item: item
                },
                success:function(data) {
                    $('#item_price').html(data.formatted);
                    $('#item_price_input').val(data.original);
                }
            });
        }
    });
</script>