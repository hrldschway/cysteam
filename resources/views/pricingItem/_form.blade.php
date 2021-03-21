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

        <a href="{{ route('items.create', ['from' => url()->current()]) }}" class="btn-sm btn-light font-weight-bolder">
            <i class="icon-xl la la-plus"></i>
        </a>
</div>
{{-- Item --}}

<div class="form-group row">
    <label for="price" class="col-md-4 col-form-label text-md-right">Original Item Price:</label>

    <div class="col-md-6">
        <div class="input-group">
            <div class="form-control-plaintext text-right">
                <span id="item_price"></span>
            </div>
        </div>
    </div>
</div>

{{-- Price --}}
<div class="form-group row">
    <label for="price" class="col-md-4 col-form-label text-md-right">Customer Price:</label>

    <div class="col-md-6">
        <input type="text" placeholder="Enter price." class="form-control text-right @error('price') is-invalid @enderror" name="price" value="{{ old('price', $pricingItem->price ?? null) }}" required/>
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
        <input type="text" placeholder="Enter discount rate." class="form-control text-right @error('discount_rate') is-invalid @enderror" name="discount_rate" value="{{ old('discount_rate', $pricingItem->discount_rate ?? null) }}"/>
        @error('discount_rate')
            <span class="invalid-feedback ml-4" role="alert">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>
</div>
{{-- Discount Rate --}}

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

        
        fetchItemPrice();

        function fetchItemPrice(item = null) {
            $.ajax({
                url:"{{ route('pricingItems.fetchItemPrice', $pricing->id) }}",
                method:"GET",
                data:{
                    item: item
                },
                success:function(data) {
                    console.log(data);
                    $('#item_price').html(data);
                }
            })
        }
    });
</script>